<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\MasterPengujian;
use App\Models\HasilPengujian;
use App\Models\HasilAkhir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OperatorUjiController extends Controller
{
    public function create($pendaftaran_id)
    {
        $pendaftaran = Pendaftaran::with(['kendaraan', 'hasilPengujians.masterPengujian'])
            ->where('status', 'disetujui')
            ->findOrFail($pendaftaran_id);

        // Ambil semua master pengujian, group by nama_pengujian
        $masterPengujians = MasterPengujian::orderBy('nama_pengujian')->get()
            ->groupBy('nama_pengujian');

        // Hasil yang sudah diinput sebelumnya (kalau ada)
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
        $pendaftaran = Pendaftaran::where('status', 'disetujui')
            ->findOrFail($pendaftaran_id);

        $request->validate([
            'hasil'                => 'required|array',
            'hasil.*.nilai'        => 'nullable|numeric',
            'hasil.*.keterangan'   => 'nullable|string|max:255',
            'hasil.*.status'       => 'required|in:lulus,tidak_lulus',
            'catatan_akhir'        => 'nullable|string|max:500',
        ]);

        // Simpan per item pengujian (upsert)
        foreach ($request->hasil as $masterId => $item) {
            HasilPengujian::updateOrCreate(
                [
                    'pendaftaran_id'      => $pendaftaran->id,
                    'master_pengujian_id' => $masterId,
                ],
                [
                    'nilai'       => $item['nilai'] ?? null,
                    'keterangan'  => $item['keterangan'] ?? null,
                    'status'      => $item['status'],
                ]
            );
        }

        // Tentukan hasil akhir: lulus jika semua item lulus
        $adaTidakLulus = collect($request->hasil)
            ->contains(fn($item) => $item['status'] === 'tidak_lulus');

        $hasilAkhir = $adaTidakLulus ? 'tidak_lulus' : 'lulus';

        // Simpan atau update hasil akhir
        HasilAkhir::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id],
            [
                'operator_id'  => Auth::id(),
                'tanggal_uji'  => now(),
                'hasil'        => $hasilAkhir,
                'catatan'      => $request->catatan_akhir,
            ]
        );

        // Update status pendaftaran
        $pendaftaran->update([
            'status' => $hasilAkhir,
        ]);

        return redirect()->route('operator.uji.show', $pendaftaran->id)
            ->with('success', 'Hasil uji berhasil disimpan. Kendaraan dinyatakan ' .
                ($hasilAkhir === 'lulus' ? '✅ LULUS' : '❌ TIDAK LULUS') . '.');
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
