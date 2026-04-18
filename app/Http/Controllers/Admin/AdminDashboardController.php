<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // ── Statistik kartu ──────────────────────────────────────
        $stats = [
            'total'       => Pendaftaran::count(),
            'menunggu'    => Pendaftaran::where('status', 'menunggu')->count(),
            'disetujui'   => Pendaftaran::where('status', 'disetujui')->count(),
            'proses'      => Pendaftaran::where('status', 'proses')->count(),
            'lulus'       => Pendaftaran::where('status', 'lulus')->count(),
            'tidak_lulus' => Pendaftaran::where('status', 'tidak_lulus')->count(),
            'ditolak'     => Pendaftaran::where('status', 'ditolak')->count(),
        ];

        // ── Grafik per bulan (12 bulan terakhir) ─────────────────
        $grafik = Pendaftaran::select(
            DB::raw('YEAR(tanggal_daftar) as tahun'),
            DB::raw('MONTH(tanggal_daftar) as bulan'),
            DB::raw('COUNT(*) as total')
        )
            ->where('tanggal_daftar', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get();

        // Mapping ke array 12 bulan lengkap (isi 0 kalau kosong)
        $grafikData  = [];
        $grafikLabel = [];
        for ($i = 11; $i >= 0; $i--) {
            $date  = now()->subMonths($i);
            $label = $date->translatedFormat('M Y'); // misal "Apr 2025"
            $grafikLabel[] = $label;

            $found = $grafik->first(
                fn($g) =>
                $g->tahun == $date->year && $g->bulan == $date->month
            );
            $grafikData[] = $found ? $found->total : 0;
        }

        // ── Pendaftaran terbaru ───────────────────────────────────
        $terbaru = Pendaftaran::with('kendaraan')
            ->latest()
            ->take(8)
            ->get();

        return view('pages.admin.dashboard', compact('stats', 'grafikLabel', 'grafikData', 'terbaru'));
    }

    public function laporanHarian()
    {
        return view('pages.admin.laporan.harian');
    }

    public function laporanBulanan()
    {
        return view('pages.admin.laporan.bulanan');
    }
}
