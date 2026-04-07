<?php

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

class OperatorHasilUjiController extends Controller
{
    /**
     * Dashboard operator
     */
    public function dashboard()
    {
        $statistics = [
            'antrian_hari_ini' => Pendaftaran::whereDate('tanggal_uji', today())
                ->where('status', 'menunggu')
                ->count(),
            'total_uji_hari_ini' => HasilAkhir::whereDate('tanggal_uji', today())->count(),
            'lulus_hari_ini' => HasilAkhir::whereDate('tanggal_uji', today())
                ->where('hasil', 'lulus')
                ->count(),
            'tidak_lulus_hari_ini' => HasilAkhir::whereDate('tanggal_uji', today())
                ->where('hasil', 'tidak_lulus')
                ->count(),
        ];

        $antrian_terbaru = Pendaftaran::with('kendaraan')
            ->where('status', 'menunggu')
            ->orderBy('tanggal_uji', 'asc')
            ->limit(5)
            ->get();

        return view('pages.operator.dashboard', compact('statistics', 'antrian_terbaru'));
    }

    /**
     * Halaman antrian
     */
    public function antrian()
    {
        $antrian = Pendaftaran::with('kendaraan')
            ->where('status', 'menunggu')
            ->orderBy('tanggal_uji', 'asc')
            ->paginate(10);

        return view('pages.operator.antrian', compact('antrian'));
    }

    /**
     * Halaman laporan
     */
    public function laporan(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth());
        $endDate = $request->get('end_date', now()->endOfMonth());

        $laporan = HasilAkhir::with(['kendaraan', 'operator'])
            ->whereBetween('tanggal_uji', [$startDate, $endDate])
            ->orderBy('tanggal_uji', 'desc')
            ->paginate(15);

        return view('pages.operator.laporan', compact('laporan', 'startDate', 'endDate'));
    }

    /**
     * Tampilan scan OCR
     */
    public function scanIndex()
    {
        return view('pages.operator.scan-ocr');
    }

    /**
     * Proses OCR
     */
    public function prosesOcr(Request $request)
    {
        $request->validate([
            'foto_kendaraan' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $path = $request->file('foto_kendaraan')->store('ocr', 'public');
        $fullPath = storage_path('app/public/' . $path);

        try {
            $tesseract = new TesseractOCR($fullPath);
            $tesseract->lang('eng');
            $tesseract->psm(8);
            $hasilOcr = $tesseract->run();
            $platResult = strtoupper(preg_replace('/[^A-Z0-9]/', '', $hasilOcr));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal proses OCR: ' . $e->getMessage());
        }

        $kendaraan = Kendaraan::where('no_plat', 'LIKE', '%' . $platResult . '%')->first();

        OcrLog::create([
            'kendaraan_id' => $kendaraan?->id,
            'gambar'       => $path,
            'hasil_text'   => $platResult,
        ]);

        if (!$kendaraan) {
            return redirect()->route('operator.uji.scan')
                ->with('warning', "Plat '$platResult' tidak ditemukan. Coba input manual.")
                ->with('plat_ocr', $platResult);
        }

        $pendaftaran = Pendaftaran::where('kendaraan_id', $kendaraan->id)
            ->where('status', 'menunggu')
            ->latest()
            ->first();

        if (!$pendaftaran) {
            return redirect()->route('operator.uji.scan')
                ->with('warning', "Kendaraan ditemukan tapi tidak ada jadwal uji aktif.");
        }

        return redirect()->route('operator.uji.hasil.create', $pendaftaran->id);
    }

    /**
     * Form input hasil uji
     */
    public function create($pendaftaranId)
    {
        $pendaftaran = Pendaftaran::with('kendaraan')->findOrFail($pendaftaranId);
        $masterPengujians = MasterPengujian::all();

        return view('pages.operator.input-hasil-uji', compact('pendaftaran', 'masterPengujians'));
    }

    /**
     * Simpan hasil uji
     */
    public function store(Request $request, $pendaftaranId)
    {
        $request->validate([
            'hasil' => 'required|array',
            'hasil.*.nilai' => 'required|numeric',
            'hasil.*.keterangan' => 'nullable|string',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($pendaftaranId);
        $masterPengujians = MasterPengujian::all();
        $adaGagal = false;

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

            $master = $masterPengujians->firstWhere('id', $pengujianId);
            if ($master && $master->batas_minimum !== null) {
                if ($data['nilai'] < $master->batas_minimum) {
                    $adaGagal = true;
                }
            }
        }

        $hasilAkhir = HasilAkhir::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id],
            [
                'kendaraan_id' => $pendaftaran->kendaraan_id,
                'operator_id'  => Auth::id(),
                'tanggal_uji'  => now(),
                'hasil'        => $adaGagal ? 'tidak_lulus' : 'lulus',
                'catatan'      => $request->catatan_akhir,
            ]
        );

        $pendaftaran->update(['status' => $adaGagal ? 'tidak_lulus' : 'lulus']);

        $statusText = $adaGagal ? 'TIDAK LULUS' : 'LULUS';

        return redirect()->route('operator.dashboard')
            ->with('success', "✅ Hasil uji berhasil disimpan! Status: $statusText");
    }
    
    /**
     * Tampilkan hasil uji
     */
    public function show($id)
    {
        $hasilAkhir = HasilAkhir::with(['kendaraan', 'pendaftaran.hasilPengujians.masterPengujian'])
            ->findOrFail($id);
            
        return view('pages.operator.hasil-show', compact('hasilAkhir'));
    }
}