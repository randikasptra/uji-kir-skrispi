<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\HasilAkhir;

class OperatorDashboardController extends Controller
{
    public function dashboard()
    {
        $statistics = [
            'antrian_hari_ini' => Pendaftaran::whereDate('jadwal_uji', today())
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
            ->orderBy('jadwal_uji', 'asc')
            ->limit(5)
            ->get();

        return view('pages.operator.dashboard', compact('statistics', 'antrian_terbaru'));
    }

    public function antrian()
    {
        $antrian = Pendaftaran::with('kendaraan')
            ->where('status', 'menunggu')
            ->orderBy('jadwal_uji', 'asc')
            ->paginate(10);

        return view('pages.operator.antrian', compact('antrian'));
    }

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
}
