<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\HasilAkhir;
use Illuminate\Support\Facades\Auth;

class OperatorDashboardController extends Controller
{
    public function dashboard()
    {
        $statistics = [
            'antrian'         => Pendaftaran::where('status', 'disetujui')->count(),
            'proses'          => Pendaftaran::where('status', 'proses')->count(),
            'lulus_hari_ini'  => HasilAkhir::where('operator_id', Auth::id())
                ->whereDate('tanggal_uji', today())
                ->where('hasil', 'lulus')->count(),
            'tidak_lulus_hari_ini' => HasilAkhir::where('operator_id', Auth::id())
                ->whereDate('tanggal_uji', today())
                ->where('hasil', 'tidak_lulus')->count(),
        ];

        $antrian_terbaru = Pendaftaran::with('kendaraan')
            ->where('status', 'disetujui')
            ->latest()
            ->take(5)
            ->get();

        return view('pages.operator.dashboard', compact('statistics', 'antrian_terbaru'));
    }

    public function antrian()
    {
        $antrians = Pendaftaran::with(['kendaraan'])
            ->where('status', 'disetujui')
            ->latest()
            ->paginate(15);

        return view('pages.operator.antrian', compact('antrians'));
    }

    public function laporan()
    {
        $riwayat = HasilAkhir::with(['kendaraan', 'pendaftaran'])
            ->where('operator_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('pages.operator.laporan', compact('riwayat'));
    }
}
