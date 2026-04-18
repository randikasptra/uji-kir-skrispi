<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;

class AdminKendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::with('user')
            ->when(request('search'), function ($q) {
                $q->where('no_plat', 'like', '%' . request('search') . '%')
                    ->orWhere('nama_pemilik', 'like', '%' . request('search') . '%')
                    ->orWhere('merk', 'like', '%' . request('search') . '%');
            })
            ->when(request('type') && request('type') !== 'semua', function ($q) {
                $q->where('vehicle_type', request('type'));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('pages.admin.kendaraan.index', compact('kendaraans'));
    }

    public function show($id)
    {
        $kendaraan = Kendaraan::with(['user', 'pendaftarans.hasilAkhir'])
            ->findOrFail($id);

        return view('pages.admin.kendaraan.show', compact('kendaraan'));
    }
}
