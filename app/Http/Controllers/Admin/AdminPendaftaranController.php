<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Kendaraan;
use App\Models\Document;
use App\Models\User;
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

    // ==================== OFFLINE ====================

    public function createOffline()
    {
        // Sesuaikan dengan sistem role yang kamu pakai:
        // Spatie: User::role('user')->orderBy('name')->get()
        // Kolom role biasa:
        $users = User::where('role', 'user')->orderBy('name')->get();

        return view('pages.admin.pendaftaran.offline', compact('users'));
    }

    public function storeOffline(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'no_plat'        => 'required|string|max:20',
            'nama_pemilik'   => 'required|string|max:100',
            'merk'           => 'required|string|max:50',
            'jenis'          => 'required|string|max:50',
            'tahun'          => 'required|integer|min:1990|max:' . date('Y'),
            'vehicle_type'   => 'required|in:baru,lama',
            'tanggal_daftar' => 'required|date',
            'ktp'            => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'stnk'           => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'srut'           => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'kartu_uji'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'sertifikat_uji' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $kendaraan = Kendaraan::create([
            'user_id'      => $request->user_id,
            'no_plat'      => strtoupper($request->no_plat),
            'nama_pemilik' => $request->nama_pemilik,
            'merk'         => $request->merk,
            'jenis'        => $request->jenis,
            'tahun'        => $request->tahun,
            'vehicle_type' => $request->vehicle_type,
        ]);

        $pendaftaran = Pendaftaran::create([
            'kendaraan_id'   => $kendaraan->id,
            'tanggal_daftar' => $request->tanggal_daftar,
            'jalur'          => 'offline',
            'status'         => 'disetujui', // admin sudah verifikasi langsung
            'catatan_admin'  => 'Pendaftaran offline oleh admin.',
        ]);

        foreach (['ktp', 'stnk', 'srut', 'kartu_uji', 'sertifikat_uji'] as $doc) {
            if ($request->hasFile($doc)) {
                $path = $request->file($doc)->store('documents', 'public');
                Document::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'document_type'  => $doc,
                    'file_path'      => $path,
                ]);
            }
        }

        return redirect()->route('admin.pendaftaran.show', $pendaftaran->id)
            ->with('success', 'Pendaftaran offline berhasil dibuat.');
    }


    public function searchPlat(Request $request)
    {
        $plat = strtoupper(trim($request->query('plat')));

        $kendaraan = Kendaraan::with('user')
            ->where('no_plat', $plat)
            ->latest()
            ->first();

        if (!$kendaraan) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found'        => true,
            'user_id'      => $kendaraan->user_id,
            'nama_pemilik' => $kendaraan->nama_pemilik,
            'merk'         => $kendaraan->merk,
            'jenis'        => $kendaraan->jenis,
            'tahun'        => $kendaraan->tahun,
            'vehicle_type' => $kendaraan->vehicle_type,
        ]);
    }
}
