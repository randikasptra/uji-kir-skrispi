<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterPengujian;
use Illuminate\Http\Request;

class AdminMasterPengujianController extends Controller
{
    public function index()
    {
        $pengujians = MasterPengujian::latest()->paginate(15);
        return view('pages.admin.master-pengujian.index', compact('pengujians'));
    }

    public function create()
    {
        return view('pages.admin.master-pengujian.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pengujian'  => 'required|string|max:255',
            'batas_minimum'   => 'nullable|numeric',
            'satuan'          => 'nullable|string|max:50',
            'keterangan'      => 'nullable|string|max:500',
        ]);

        MasterPengujian::create($request->only([
            'nama_pengujian', 'batas_minimum', 'satuan', 'keterangan'
        ]));

        return redirect()->route('admin.master-pengujian.index')
            ->with('success', 'Item pengujian berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pengujian = MasterPengujian::findOrFail($id);
        return view('pages.admin.master-pengujian.form', compact('pengujian'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pengujian'  => 'required|string|max:255',
            'batas_minimum'   => 'nullable|numeric',
            'satuan'          => 'nullable|string|max:50',
            'keterangan'      => 'nullable|string|max:500',
        ]);

        $pengujian = MasterPengujian::findOrFail($id);
        $pengujian->update($request->only([
            'nama_pengujian', 'batas_minimum', 'satuan', 'keterangan'
        ]));

        return redirect()->route('admin.master-pengujian.index')
            ->with('success', 'Item pengujian berhasil diupdate.');
    }

    public function destroy($id)
    {
        MasterPengujian::findOrFail($id)->delete();
        return back()->with('success', 'Item pengujian berhasil dihapus.');
    }
}