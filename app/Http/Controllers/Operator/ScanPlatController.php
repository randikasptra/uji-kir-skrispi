<?php
// app/Http/Controllers/Operator/ScanPlatController.php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Kendaraan;
use App\Models\OcrLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ScanPlatController extends Controller
{
    /**
     * Tampilkan form scan
     */
    public function index()
    {
        return view('pages.operator.uji.scan-ocr');
    }

    /**
     * Proses OCR dari gambar base64
     */
    public function ocr(Request $request)
    {
        $request->validate([
            'image' => 'required|string'
        ]);

        try {
            // Extract base64 image
            $imageData = $request->image;
            if (strpos($imageData, 'base64,') !== false) {
                $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
            }
            $imageBinary = base64_decode($imageData);

            // Simpan gambar ke storage
            $filename = 'ocr_' . date('Ymd_His') . '_' . uniqid() . '.jpg';
            $imagePath = 'ocr_images/' . $filename;
            Storage::disk('public')->put($imagePath, $imageBinary);
            $fullPath = Storage::disk('public')->path($imagePath);

            // Proses OCR dengan Tesseract
            $result = $this->ocrWithTesseract($fullPath);

            // Extract plat nomor dari hasil OCR
            $plat = $this->extractPlateNumber($result);

            // Cari kendaraan berdasarkan plat yang terdeteksi
            $kendaraan = null;
            $status = 'tidak_dikenal';
            $noPlatTerbaca = null;

            if ($plat) {
                $noPlatTerbaca = $plat;
                $kendaraan = Kendaraan::where('no_plat', 'LIKE', "%{$plat}%")->first();

                if ($kendaraan) {
                    // Cek apakah plat cocok persis atau mirip
                    $similarity = similar_text(strtoupper($kendaraan->no_plat), strtoupper($plat), $percent);
                    $status = ($percent >= 80) ? 'cocok' : 'tidak_cocok';
                } else {
                    $status = 'tidak_dikenal';
                }
            }

            // Simpan ke database OCR Logs
            $ocrLog = OcrLog::create([
                'kendaraan_id' => $kendaraan?->id,
                'no_plat_terbaca' => $noPlatTerbaca,
                'gambar' => $imagePath,
                'hasil_teks' => $result,
                'confidence' => $this->calculateConfidence($result, $plat),
                'status' => $status,
            ]);

            Log::info('OCR Processed', [
                'log_id' => $ocrLog->id,
                'plat_detected' => $noPlatTerbaca,
                'status' => $status,
            ]);

            if ($plat) {
                return response()->json([
                    'success' => true,
                    'plat' => $plat,
                    'status' => $status,
                    'log_id' => $ocrLog->id
                ]);
            }

            return response()->json([
                'success' => false,
                'plat' => null,
                'message' => 'Plat nomor tidak terdeteksi',
                'log_id' => $ocrLog->id
            ]);
        } catch (\Exception $e) {
            Log::error('OCR Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'plat' => null,
                'message' => 'Gagal memproses OCR: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Proses OCR dengan Tesseract (Windows)
     */
    private function ocrWithTesseract($imagePath)
    {
        // Path ke Python 3.11
        $pythonPath = 'py';
        $scriptPath = base_path('ocr_plate.py');

        if (!file_exists($scriptPath)) {
            throw new \Exception("ocr_plate.py not found at: {$scriptPath}");
        }

        $command = sprintf('"%s" -3.11 "%s" "%s"', $pythonPath, $scriptPath, $imagePath);

        Log::info('Running EasyOCR command: ' . $command);

        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open($command, $descriptors, $pipes);

        if (!is_resource($process)) {
            throw new \Exception('Failed to start EasyOCR process');
        }

        fclose($pipes[0]);
        $stdout   = stream_get_contents($pipes[1]);
        $stderr   = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exitCode = proc_close($process);

        Log::info('EasyOCR output', [
            'stdout'   => $stdout,
            'stderr'   => $stderr,
            'exitCode' => $exitCode,
        ]);

        if ($exitCode !== 0 || empty(trim($stdout))) {
            throw new \Exception('EasyOCR failed: ' . $stderr);
        }

        $data = json_decode(trim($stdout), true);

        if (!$data || !$data['success']) {
            throw new \Exception('EasyOCR error: ' . ($data['error'] ?? 'unknown'));
        }

        return $data['text'];
    }

    /**
     * Extract plat nomor dari hasil OCR
     */
    private function extractPlateNumber($text)
    {
        $text = strtoupper(trim($text));
        $text = preg_replace('/[^A-Z0-9\s]/', '', $text);
        $text = preg_replace('/\s+/', ' ', $text);

        Log::info('OCR cleaned text: ' . $text);

        // Coba match pattern plat lengkap dulu: B 1387 DKC
        if (preg_match('/\b([A-Z]{1,2})\s+(\d{3,4})\s+([A-Z]{1,3})\b/', $text, $m)) {
            $plat = "{$m[1]} {$m[2]} {$m[3]}";
            Log::info('Extracted plate (full): ' . $plat);
            return $plat;
        }

        // Fallback: token-based parsing
        $tokens = explode(' ', $text);
        $hurufAwal  = null;
        $angka      = null;
        $hurufAkhir = null;

        foreach ($tokens as $token) {
            $token = trim($token);
            if (empty($token)) continue;

            // Skip angka 2 digit kebawah (bulan/tahun seperti 05, 26, 09, 27)
            if (preg_match('/^\d{1,2}$/', $token)) continue;

            // Angka 3-4 digit → nomor plat
            if (preg_match('/^\d{3,4}$/', $token) && !$angka) {
                $angka = $token;
            }
            // Huruf murni
            elseif (preg_match('/^[A-Z]{1,3}$/', $token)) {
                if (!$hurufAwal) {
                    $hurufAwal = $token[0];
                } elseif (!$hurufAkhir) {
                    $hurufAkhir = $token;
                }
            }
            // Token campuran "P18" → ambil huruf pertama
            elseif (preg_match('/^([A-Z])(\d+)$/', $token, $m) && !$hurufAwal) {
                $hurufAwal = $m[1];
                if (!$angka && strlen($m[2]) >= 3) {
                    $angka = $m[2];
                }
            }
            // Token "B1387DKC" → split langsung
            elseif (preg_match('/^([A-Z]{1,2})(\d{3,4})([A-Z]{1,3})$/', $token, $m)) {
                $hurufAwal  = $hurufAwal  ?? $m[1];
                $angka      = $angka      ?? $m[2];
                $hurufAkhir = $hurufAkhir ?? $m[3];
            }
        }

        if ($hurufAwal && $angka) {
            $plat = $hurufAkhir
                ? "{$hurufAwal} {$angka} {$hurufAkhir}"
                : "{$hurufAwal} {$angka}";
            Log::info('Extracted plate (token): ' . $plat);
            return $plat;
        }

        return null;
    }
    /**
     * Hitung confidence/akurasi OCR
     */
    private function calculateConfidence($rawText, $detectedPlate)
    {
        if (!$detectedPlate) {
            return 0;
        }

        // Estimasi confidence berdasarkan panjang teks dan pattern match
        $textLength = strlen($rawText);
        $plateLength = strlen($detectedPlate);

        if ($textLength == 0) {
            return 0;
        }

        // Basic confidence calculation
        $confidence = ($plateLength / $textLength) * 100;

        // Cap at 95%
        return min(round($confidence, 2), 95);
    }

    /**
     * Cari kendaraan dari plat nomor (via input manual)
     */
    public function cari(Request $request)
    {
        $request->validate([
            'no_plat' => 'required|string|min:3'
        ]);

        $noPlat = strtoupper(trim($request->no_plat));

        // Cari kendaraan dengan plat yang cocok
        $kendaraan = Kendaraan::where('no_plat', 'LIKE', "%{$noPlat}%")->first();

        if (!$kendaraan) {
            return redirect()->route('operator.scan-plat.index')
                ->withErrors(['no_plat' => "Kendaraan dengan plat '{$noPlat}' tidak ditemukan"]);
        }

        // Cari pendaftaran yang sudah disetujui dan belum diuji
        $pendaftaran = Pendaftaran::where('kendaraan_id', $kendaraan->id)
            ->where('status', 'disetujui')
            ->first();

        if (!$pendaftaran) {
            return redirect()->route('operator.scan-plat.index')
                ->withErrors(['no_plat' => "Kendaraan dengan plat '{$noPlat}' belum terdaftar atau belum disetujui"]);
        }

        // Redirect ke form pengujian
        return redirect()->route('operator.uji.create', $pendaftaran->id);
    }
}
