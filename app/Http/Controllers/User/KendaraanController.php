<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::where('user_id', Auth::id())->get();
        return view('pages.user.kendaraan.index', compact('kendaraans'));
    }

    public function create()
    {
        return view('pages.user.kendaraan.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_plat'      => 'required|unique:kendaraans,no_plat',
            'nama_pemilik' => 'required|string|max:255',
            'alamat'       => 'nullable|string',  // Tambahkan ini
            'merk'         => 'required|string|max:100',
            'jenis'        => 'required|string|max:50',
            'tahun'        => 'required|numeric|min:1980|max:' . date('Y'),
            'vehicle_type' => 'required|in:baru,lama',
            'bahan_bakar'  => 'required|in:bensin,diesel',
        ]);

        Kendaraan::create([
            'no_plat'      => strtoupper($request->no_plat),
            'nama_pemilik' => $request->nama_pemilik,
            'alamat'       => $request->alamat,  // Tambahkan ini
            'merk'         => strtoupper($request->merk),
            'jenis'        => $request->jenis,
            'tahun'        => $request->tahun,
            'vehicle_type' => $request->vehicle_type,
            'bahan_bakar'  => $request->bahan_bakar,
            'user_id'      => Auth::id(),
            'fotos'        => null,  // Tambahkan ini jika diperlukan
        ]);

        return redirect()->route('user.kendaraan.index')
            ->with('success', 'Kendaraan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $kendaraan = Kendaraan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'no_plat'      => 'required|unique:kendaraans,no_plat,' . $id,
            'nama_pemilik' => 'required|string|max:255',
            'alamat'       => 'nullable|string',  // Tambahkan ini
            'merk'         => 'required|string|max:100',
            'jenis'        => 'required|string|max:50',
            'tahun'        => 'required|numeric|min:1980|max:' . date('Y'),
            'vehicle_type' => 'required|in:baru,lama',
            'bahan_bakar'  => 'required|in:bensin,diesel',
        ]);

        $kendaraan->update([
            'no_plat'      => strtoupper($request->no_plat),
            'nama_pemilik' => $request->nama_pemilik,
            'alamat'       => $request->alamat,  // Tambahkan ini
            'merk'         => strtoupper($request->merk),
            'jenis'        => $request->jenis,
            'tahun'        => $request->tahun,
            'vehicle_type' => $request->vehicle_type,
            'bahan_bakar'  => $request->bahan_bakar,
        ]);

        return redirect()->route('user.kendaraan.index')
            ->with('success', 'Kendaraan berhasil diupdate!');
    }

    public function edit($id)
    {
        $kendaraan = Kendaraan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('pages.user.kendaraan.form', compact('kendaraan'));
    }


    public function destroy($id)
    {
        $kendaraan = Kendaraan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $kendaraan->delete();

        return redirect()->route('user.kendaraan.index')
            ->with('success', 'Kendaraan berhasil dihapus!');
    }
}
