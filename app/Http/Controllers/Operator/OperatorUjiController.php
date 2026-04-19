<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\MasterPengujian;
use App\Models\HasilPengujian;
use App\Models\HasilAkhir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OperatorUjiController extends Controller
{
    public function create($pendaftaran_id)
    {
        $pendaftaran = Pendaftaran::with(['kendaraan', 'hasilPengujians.masterPengujian'])
            ->where('status', 'disetujui')
            ->findOrFail($pendaftaran_id);

        $tahun        = $pendaftaran->kendaraan->tahun;
        $bahan_bakar  = $pendaftaran->kendaraan->bahan_bakar ?? null;

        // Ambil master pengujian yang relevan
        // Filter emisi sesuai tahun kendaraan
        $masterPengujians = MasterPengujian::orderBy('urutan')
            ->get()
            ->filter(function ($item) use ($tahun, $bahan_bakar) {

                // Filter berdasarkan tahun_dari & tahun_sampai
                if ($item->tahun_dari && $tahun < $item->tahun_dari) return false;
                if ($item->tahun_sampai && $tahun > $item->tahun_sampai) return false;

                // Filter bahan bakar — kalau ada filter & tidak cocok, skip
                if ($item->bahan_bakar && $bahan_bakar) {
                    if (strtolower($item->bahan_bakar) !== strtolower($bahan_bakar)) return false;
                }

                return true;
            })
            ->groupBy('kategori'); // Group: 'Pra Uji' & 'Uji Teknis'

        // Hasil yang sudah pernah diinput
        $hasilExisting = $pendaftaran->hasilPengujians
            ->keyBy('master_pengujian_id');

        return view('pages.operator.uji.create', compact(
            'pendaftaran',
            'masterPengujians',
            'hasilExisting'
        ));
    }

    public function store(Request $request, $pendaftaran_id)
    {
        $pendaftaran = Pendaftaran::with('kendaraan')
            ->where('status', 'disetujui')
            ->findOrFail($pendaftaran_id);

        $request->validate([
            'hasil'              => 'required|array',
            'hasil.*.nilai'      => 'nullable|numeric',
            'hasil.*.keterangan' => 'nullable|string|max:255',
            'hasil.*.status'     => 'required|in:lulus,tidak_lulus',
            'catatan_akhir'      => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($request, $pendaftaran) {

            // Simpan tiap item (upsert)
            foreach ($request->hasil as $masterId => $item) {
                HasilPengujian::updateOrCreate(
                    [
                        'pendaftaran_id'      => $pendaftaran->id,
                        'master_pengujian_id' => $masterId,
                    ],
                    [
                        'nilai'      => $item['nilai'] ?? null,
                        'keterangan' => $item['keterangan'] ?? null,
                        'status'     => $item['status'],
                    ]
                );
            }

            // Hasil akhir otomatis dari semua item
            $adaTidakLulus = collect($request->hasil)
                ->contains(fn($i) => $i['status'] === 'tidak_lulus');

            $hasilAkhir = $adaTidakLulus ? 'tidak_lulus' : 'lulus';

            HasilAkhir::updateOrCreate(
                ['pendaftaran_id' => $pendaftaran->id],
                [
                    'kendaraan_id' => $pendaftaran->kendaraan_id,
                    'operator_id'  => Auth::id(),
                    'tanggal_uji'  => now(),
                    'hasil'        => $hasilAkhir,
                    'catatan'      => $request->catatan_akhir,
                ]
            );

            $pendaftaran->update(['status' => $hasilAkhir]);
        });

        $hasilAkhir = $pendaftaran->fresh()->status;

        return redirect()->route('operator.uji.show', $pendaftaran->id)
            ->with('success', 'Hasil uji disimpan. Kendaraan dinyatakan ' .
                ($hasilAkhir === 'lulus' ? 'LULUS ✅' : 'TIDAK LULUS ❌'));
    }

    public function show($pendaftaran_id)
    {
        $pendaftaran = Pendaftaran::with([
            'kendaraan.user',
            'hasilPengujians.masterPengujian',
            'hasilAkhir.operator',
        ])->findOrFail($pendaftaran_id);

        return view('pages.operator.uji.show', compact('pendaftaran'));
    }
}
