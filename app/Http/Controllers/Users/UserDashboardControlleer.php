<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\Pendaftaran;
use App\Models\HasilAkhir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $kendaraan = Kendaraan::where('nama_pemilik', 'LIKE', '%' . $user->name . '%')->get();
        
        $statistics = [
            'total_kendaraan' => $kendaraan->count(),
            'pendaftaran_aktif' => Pendaftaran::whereIn('kendaraan_id', $kendaraan->pluck('id'))
                ->where('status', 'menunggu')
                ->count(),
            'riwayat_ujian' => HasilAkhir::whereIn('kendaraan_id', $kendaraan->pluck('id'))->count(),
        ];

        $riwayat_terbaru = HasilAkhir::with(['kendaraan'])
            ->whereIn('kendaraan_id', $kendaraan->pluck('id'))
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('pages.user.dashboard', compact('statistics', 'riwayat_terbaru', 'kendaraan'));
    }
}