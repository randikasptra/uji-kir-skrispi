<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kendaraan;
use App\Models\Pendaftaran;
use App\Models\HasilAkhir;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $statistics = [
            'total_users' => User::count(),
            'total_kendaraan' => Kendaraan::count(),
            'total_pengujian' => HasilAkhir::count(),
            'pendaftaran_aktif' => Pendaftaran::where('status', 'menunggu')->count(),
            'lulus_hari_ini' => HasilAkhir::whereDate('tanggal_uji', today())
                ->where('hasil', 'lulus')
                ->count(),
            'tidak_lulus_hari_ini' => HasilAkhir::whereDate('tanggal_uji', today())
                ->where('hasil', 'tidak_lulus')
                ->count(),
        ];

        $recent_ujian = HasilAkhir::with(['kendaraan', 'operator'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $chart_data = $this->getChartData();

        return view('pages.admin.dashboard', compact('statistics', 'recent_ujian', 'chart_data'));
    }

    private function getChartData()
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $data['labels'][] = $date->format('d M');
            $data['lulus'][] = HasilAkhir::whereDate('tanggal_uji', $date)
                ->where('hasil', 'lulus')
                ->count();
            $data['tidak_lulus'][] = HasilAkhir::whereDate('tanggal_uji', $date)
                ->where('hasil', 'tidak_lulus')
                ->count();
        }
        return $data;
    }

    public function laporanHarian(Request $request)
    {
        $date = $request->get('date', today());
        $laporan = HasilAkhir::with(['kendaraan', 'operator'])
            ->whereDate('tanggal_uji', $date)
            ->get();

        return view('pages.admin.laporan-harian', compact('laporan', 'date'));
    }

    public function laporanBulanan(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        
        $laporan = HasilAkhir::with(['kendaraan', 'operator'])
            ->whereYear('tanggal_uji', $year)
            ->whereMonth('tanggal_uji', $month)
            ->get();

        return view('pages.admin.laporan-bulanan', compact('laporan', 'month', 'year'));
    }
}