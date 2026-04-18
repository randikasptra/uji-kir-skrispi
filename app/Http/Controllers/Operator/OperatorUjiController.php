<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\HasilAkhir;
use App\Models\HasilPengujian;
use App\Models\MasterPengujian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OperatorUjiController extends Controller
{
    // Form input hasil uji
    public function create(Pendaftaran $pendaftaran)
    {
        // Pastikan status disetujui
        abort_if($pendaftaran->status !== 'disetujui', 403, 'Pendaftaran belum disetujui.');

        $masterPengujians = MasterPengujian::all();
        $pendaftaran->load('kendaraan');

        // Update status jadi proses
        $pendaftaran->update(['status' => 'proses']);

        return view('pages.operator.uji.create', compact('pendaftaran', 'masterPengujians'));
    }

    // Simpan hasil uji
    public function store(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate([
            'hasil_pengujian'               => 'required|array',
            'hasil_pengujian.*.nilai'        => 'nullable|numeric',
            'hasil_pengujian.*.keterangan'   => 'nullable|string|max:255',
            'hasil_pengujian.*.status'       => 'required|in:lulus,tidak_lulus',
            'hasil'                          => 'required|in:lulus,tidak_lulus',
            'catatan'                        => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($request, $pendaftaran) {

            // Simpan tiap item pengujian
            foreach ($request->hasil_pengujian as $masterId => $item) {
                HasilPengujian::create([
                    'pendaftaran_id'     => $pendaftaran->id,
                    'master_pengujian_id' => $masterId,
                    'nilai'              => $item['nilai'] ?? null,
                    'keterangan'         => $item['keterangan'] ?? null,
                    'status'             => $item['status'],
                ]);
            }

            // Simpan hasil akhir
            HasilAkhir::create([
                'pendaftaran_id' => $pendaftaran->id,
                'kendaraan_id'   => $pendaftaran->kendaraan_id,
                'operator_id'    => Auth::id(),
                'tanggal_uji'    => now(),
                'hasil'          => $request->hasil,
                'catatan'        => $request->catatan,
            ]);

            // Update status pendaftaran
            $pendaftaran->update(['status' => $request->hasil]);
        });

        return redirect()->route('operator.antrian')
            ->with('success', 'Hasil uji berhasil disimpan.');
    }

    // Detail hasil uji
    public function show($id)
    {
        $hasil = HasilAkhir::with([
            'kendaraan',
            'pendaftaran.hasilPengujians.masterPengujian'
        ])
            ->findOrFail($id);

        return view('pages.operator.uji.show', compact('hasil'));
    }
}
