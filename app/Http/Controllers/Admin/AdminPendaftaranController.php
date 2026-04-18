<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class AdminPendaftaranController extends Controller
{
    public function index()
    {
        $query = Pendaftaran::with(['kendaraan.user'])->latest();

        if (request('status') && request('status') !== 'semua') {
            $query->where('status', request('status'));
        }

        if (request('search')) {
            $query->whereHas('kendaraan', function ($q) {
                $q->where('no_plat', 'like', '%' . request('search') . '%')
                  ->orWhere('nama_pemilik', 'like', '%' . request('search') . '%');
            });
        }

        $pendaftarans = $query->paginate(15)->withQueryString();

        return view('pages.admin.pendaftaran.index', compact('pendaftarans'));
    }

    public function show($id)
    {
        $pendaftaran = Pendaftaran::with(['kendaraan.user', 'documents', 'hasilAkhir'])
            ->findOrFail($id);

        return view('pages.admin.pendaftaran.show', compact('pendaftaran'));
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->update([
            'status'        => 'disetujui',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()->route('admin.pendaftaran.show', $id)
            ->with('success', 'Pendaftaran berhasil disetujui.');
    }

    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:500',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()->route('admin.pendaftaran.show', $id)
            ->with('success', 'Pendaftaran berhasil ditolak.');
    }
}