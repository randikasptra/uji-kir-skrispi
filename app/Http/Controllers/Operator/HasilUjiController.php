<?php
// app/Http/Controllers/Operator/HasilUjiController.php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\MasterPengujian;
use App\Models\HasilPengujian;
use App\Models\HasilAkhir;
use App\Models\OcrLog;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use thiagoalessio\TesseractOCR\TesseractOCR;

class HasilUjiController extends Controller
{
    // Step 1: Tampilan scan OCR
    public function scanIndex()
    {
        return view('pages.operator.scan-ocr');
    }

    // Step 2: Proses foto → OCR → cari kendaraan
    public function prosesOcr(Request $request)
    {
        $request->validate([
            'foto_kendaraan' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        // Simpan foto
        $path = $request->file('foto_kendaraan')->store('ocr', 'public');
        $fullPath = storage_path('app/public/' . $path);

        // Proses OCR dengan Tesseract
        try {
            $hasilOcr = (new TesseractOCR($fullPath))
                ->lang('eng')
                ->psm(8)   // mode single word — cocok untuk plat
                ->run();

            // Bersihkan hasil OCR (hapus spasi & karakter aneh)
            $platResult = strtoupper(preg_replace('/[^A-Z0-9]/', '', $hasilOcr));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal proses OCR: ' . $e->getMessage());
        }

        // Simpan log OCR
        $kendaraan = Kendaraan::where('no_plat', 'LIKE', '%' . $platResult . '%')->first();

        OcrLog::create([
            'kendaraan_id' => $kendaraan?->id,
            'gambar'       => $path,
            'hasil_text'   => $platResult,
        ]);

        if (!$kendaraan) {
            return redirect()->route('operator.scan')
                ->with('warning', "Plat '$platResult' tidak ditemukan. Coba input manual.")
                ->with('plat_ocr', $platResult);
        }

        // Cari pendaftaran aktif kendaraan ini
        $pendaftaran = Pendaftaran::where('kendaraan_id', $kendaraan->id)
            ->where('status', 'menunggu')
            ->latest()
            ->first();

        if (!$pendaftaran) {
            return redirect()->route('operator.scan')
                ->with('warning', "Kendaraan ditemukan tapi tidak ada jadwal uji aktif.");
        }

        return redirect()->route('operator.hasil-uji.create', $pendaftaran->id);
    }

    // Step 3: Form input hasil uji
    public function create($pendaftaranId)
    {
        $pendaftaran   = Pendaftaran::with('kendaraan')->findOrFail($pendaftaranId);
        $masterPengujians = MasterPengujian::all();

        return view('pages.operator.input-hasil-uji', compact('pendaftaran', 'masterPengujians'));
    }

    // Step 4: Simpan hasil uji
    public function store(Request $request, $pendaftaranId)
    {
        $request->validate([
            'hasil'            => 'required|array',
            'hasil.*.nilai'    => 'required|numeric',
            'hasil.*.keterangan' => 'nullable|string',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($pendaftaranId);
        $masterPengujians = MasterPengujian::all();

        $adaGagal = false;

        // Di method store, ganti bagian ini:
        foreach ($request->hasil as $pengujianId => $data) {
            HasilPengujian::updateOrCreate(
                [
                    'pendaftaran_id' => $pendaftaran->id,
                    'pengujian_id'   => $pengujianId,
                ],
                [
                    'nilai'      => $data['nilai'],
                    'keterangan' => $data['keterangan'] ?? null,
                ]
            );

            // ✅ PERBAIKAN DI SINI
            $master = $masterPengujians->firstWhere('id', $pengujianId);
            if ($master && $master->batas_minimum !== null) {
                if ($data['nilai'] < $master->batas_minimum) {
                    $adaGagal = true;
                }
            }
        }
        // Simpan hasil akhir
        HasilAkhir::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id],
            [
                'kendaraan_id' => $pendaftaran->kendaraan_id,
                'operator_id'  => Auth::id(),
                'tanggal_uji'  => now(),
                'hasil'        => $adaGagal ? 'tidak_lulus' : 'lulus',
                'catatan'      => $request->catatan_akhir,
            ]
        );

        // Update status pendaftaran
        $pendaftaran->update(['status' => $adaGagal ? 'tidak_lulus' : 'lulus']);

        return redirect()->route('operator.dashboard')
            ->with('success', 'Hasil uji berhasil disimpan! Status: ' . ($adaGagal ? 'Tidak Lulus' : 'Lulus'));
    }
}
