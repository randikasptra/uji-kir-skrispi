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
        $tesseractPath = 'C:\\Program Files\\Tesseract-OCR\\tesseract.exe';
        $tessdata      = 'C:\\Program Files\\Tesseract-OCR\\tessdata';

        if (!file_exists($tesseractPath)) {
            throw new \Exception("Tesseract not found at: {$tesseractPath}");
        }

        // Set env via putenv — lebih reliable dari set command
        putenv("TESSDATA_PREFIX={$tessdata}");

        $results = [];

        foreach ([7, 6, 8] as $psm) {
            $command = sprintf(
                '"%s" "%s" stdout -l eng --psm %d --oem 3',
                $tesseractPath,
                $imagePath,
                $psm
            );

            Log::info("Trying PSM {$psm}: {$command}");

            // Pakai proc_open — lebih reliable dari shell_exec di Windows
            $descriptors = [
                0 => ['pipe', 'r'],  // stdin
                1 => ['pipe', 'w'],  // stdout
                2 => ['pipe', 'w'],  // stderr
            ];

            $env = array_merge($_ENV, ['TESSDATA_PREFIX' => $tessdata]);
            $process = proc_open($command, $descriptors, $pipes, null, $env);

            if (is_resource($process)) {
                fclose($pipes[0]);
                $stdout = stream_get_contents($pipes[1]);
                $stderr = stream_get_contents($pipes[2]);
                fclose($pipes[1]);
                fclose($pipes[2]);
                $exitCode = proc_close($process);

                Log::info("PSM {$psm} result", [
                    'stdout' => $stdout,
                    'stderr' => $stderr,
                    'exit'   => $exitCode,
                ]);

                if ($exitCode === 0 && !empty(trim($stdout))) {
                    $results[] = trim($stdout);
                }
            }
        }

        if (empty($results)) {
            throw new \Exception('Tesseract returned no output for all PSM modes');
        }

        return implode("\n", $results);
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

        // Ambil semua token
        $tokens = explode(' ', $text);

        $hurufAwal = null;
        $angka     = null;
        $hurufAkhir = null;

        foreach ($tokens as $token) {
            // Token angka murni → nomor plat
            if (preg_match('/^\d{1,4}$/', $token) && !$angka) {
                $angka = $token;
            }
            // Token huruf murni 1-3 char → huruf awal atau akhir
            elseif (preg_match('/^[A-Z]{1,3}$/', $token)) {
                if (!$hurufAwal) {
                    $hurufAwal = $token[0]; // Ambil 1 karakter saja (B, D, F, dll)
                } else {
                    $hurufAkhir = $token;
                }
            }
            // Token campuran seperti "P18" → kemungkinan huruf awal yg salah baca
            elseif (preg_match('/^[A-Z]\d+$/', $token) && !$hurufAwal) {
                $hurufAwal = $token[0]; // Ambil huruf pertamanya saja
            }
            // Token campuran seperti "B1387" → split
            elseif (preg_match('/^([A-Z]{1,2})(\d{1,4})([A-Z]{0,3})$/', $token, $m)) {
                $hurufAwal  = $hurufAwal  ?? $m[1];
                $angka      = $angka      ?? $m[2];
                $hurufAkhir = $hurufAkhir ?? ($m[3] ?: null);
            }
        }

        if ($hurufAwal && $angka) {
            $plat = $hurufAkhir
                ? "{$hurufAwal} {$angka} {$hurufAkhir}"
                : "{$hurufAwal} {$angka}";
            Log::info('Extracted plate: ' . $plat);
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
