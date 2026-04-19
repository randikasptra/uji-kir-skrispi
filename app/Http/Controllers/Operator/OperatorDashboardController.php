<?php
// app/Http/Controllers/Operator/OperatorDashboardController.php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use thiagoalessio\TesseractOCR\TesseractOCR;

class OperatorDashboardController extends Controller
{
    public function dashboard()
    {
        // Statistics data
        $statistics = [
            'antrian' => Pendaftaran::where('status', 'disetujui')->count(),
            'proses' => Pendaftaran::where('status', 'proses')->count(),
            'lulus_hari_ini' => Pendaftaran::where('status', 'lulus')
                ->whereDate('updated_at', today())
                ->count(),
            'tidak_lulus_hari_ini' => Pendaftaran::where('status', 'tidak_lulus')
                ->whereDate('updated_at', today())
                ->count(),
        ];

        // Antrian terbaru (5 data terbaru)
        $antrian_terbaru = Pendaftaran::with('kendaraan')
            ->where('status', 'disetujui')
            ->orderBy('created_at', 'asc')
            ->limit(5)
            ->get();

        return view('pages.operator.dashboard', compact('statistics', 'antrian_terbaru'));
    }

    public function antrian()
    {
        $antrians = Pendaftaran::with('kendaraan')
            ->where('status', 'disetujui')
            ->orderBy('created_at', 'asc')
            ->paginate(15);

        return view('pages.operator.antrian', compact('antrians'));
    }

    public function laporan()
    {
        $laporan = Pendaftaran::with(['kendaraan', 'hasilAkhir'])
            ->whereIn('status', ['lulus', 'tidak_lulus'])
            ->orderBy('updated_at', 'desc')
            ->paginate(20);

        return view('pages.operator.laporan', compact('laporan'));
    }
    
    // ==================== OCR METHODS ====================

    /**
     * Tampilkan halaman scan plat
     */
    public function scanPlat()
    {
        return view('pages.operator.uji.scan-ocr');
    }

    /**
     * Proses OCR dari gambar base64
     */
    public function ocrPlat(Request $request)
    {
        $request->validate([
            'image' => 'required|string'
        ]);

        try {
            // Extract base64 image
            $imageData = $request->image;

            // Hapus prefix base64 jika ada
            if (strpos($imageData, 'base64,') !== false) {
                $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $imageData);
            }

            // Decode base64 ke binary
            $imageBinary = base64_decode($imageData);

            // Buat folder temp jika belum ada
            $tempDir = storage_path('app/temp');
            if (!file_exists($tempDir)) {
                mkdir($tempDir, 0777, true);
            }

            // Simpan ke temporary file
            $tempPath = $tempDir . '/ocr_' . uniqid() . '.jpg';
            file_put_contents($tempPath, $imageBinary);

            // Proses OCR dengan Tesseract
            $tesseract = new TesseractOCR($tempPath);
            $tesseract->lang('eng'); // Sementara pake english dulu
            $tesseract->psm(8); // Treat image as a single word

            $result = $tesseract->run();

            // Hapus temp file
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }

            // Clean up result - ambil yang mirip plat nomor
            $plat = $this->extractPlateNumber($result);

            if ($plat) {
                return response()->json([
                    'success' => true,
                    'plat' => $plat
                ]);
            }

            return response()->json([
                'success' => false,
                'plat' => null,
                'message' => 'Plat nomor tidak terdeteksi'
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
     * Extract plat nomor dari hasil OCR
     */
    private function extractPlateNumber($text)
    {
        // Pattern plat nomor Indonesia
        $patterns = [
            '/[A-Z]{1,2}\s?\d{1,4}\s?[A-Z]{1,3}/i',  // B 1234 XYZ
            '/[A-Z]{1,2}\d{1,4}[A-Z]{1,3}/i',         // B1234XYZ
            '/[A-Z]{1,2}\s?\d{1,4}\s?[A-Z]{0,3}/i',   // B 1234
            '/\b[A-Z0-9]{5,10}\b/i'                   // Generic alphanumeric
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                // Clean up: hapus spasi berlebih dan uppercase
                $plat = strtoupper(preg_replace('/\s+/', ' ', $matches[0]));
                $plat = trim($plat);

                // Validasi minimal panjang (plat minimal 5 karakter)
                if (strlen($plat) >= 5) {
                    return $plat;
                }
            }
        }

        return null;
    }

    /**
     * Cari pendaftaran berdasarkan plat nomor
     */
    public function cariPlat(Request $request)
    {
        $request->validate([
            'no_plat' => 'required|string|min:3'
        ]);

        $noPlat = strtoupper(trim($request->no_plat));

        // Cari kendaraan dengan plat yang cocok
        $kendaraan = Kendaraan::where('no_plat', 'LIKE', "%{$noPlat}%")->first();

        if (!$kendaraan) {
            return redirect()->route('operator.scan-plat')
                ->withErrors(['no_plat' => "Kendaraan dengan plat '{$noPlat}' tidak ditemukan"]);
        }

        // Cari pendaftaran yang sudah disetujui dan belum diuji
        $pendaftaran = Pendaftaran::where('kendaraan_id', $kendaraan->id)
            ->where('status', 'disetujui')
            ->first();

        if (!$pendaftaran) {
            return redirect()->route('operator.scan-plat')
                ->withErrors(['no_plat' => "Kendaraan dengan plat '{$noPlat}' belum terdaftar atau belum disetujui"]);
        }

        // Redirect ke form pengujian
        return redirect()->route('operator.uji.create', $pendaftaran->id);
    }
}
