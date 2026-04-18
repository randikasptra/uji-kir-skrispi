<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Statistik
        $statistics = [
            'total_kendaraan' => Kendaraan::where('user_id', $userId)->count(),

            'pendaftaran_aktif' => Pendaftaran::whereHas(
                'kendaraan',
                fn($q) =>
                $q->where('user_id', $userId)
            )
                ->whereIn('status', ['menunggu', 'disetujui', 'proses'])
                ->count(),

            'riwayat_ujian' => Pendaftaran::whereHas(
                'kendaraan',
                fn($q) =>
                $q->where('user_id', $userId)
            )
                ->whereIn('status', ['lulus', 'tidak_lulus'])
                ->count(),
        ];

        // 5 riwayat terbaru
        $riwayat_terbaru = Pendaftaran::whereHas(
            'kendaraan',
            fn($q) =>
            $q->where('user_id', $userId)
        )
            ->with('kendaraan')
            ->latest()
            ->take(5)
            ->get();

        return view('pages.user.dashboard', compact('statistics', 'riwayat_terbaru'));
    }
}
