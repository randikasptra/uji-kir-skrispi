@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-4 flex justify-between items-center">
        <div>
            <h1 class="text-white font-bold text-xl">Daftar Kendaraan</h1>
            <p class="text-emerald-100 text-sm mt-1">Kelola data kendaraan Anda</p>
        </div>
        <a href="{{ route('user.kendaraan.create') }}" 
            class="bg-white text-emerald-600 hover:bg-emerald-50 px-4 py-2 rounded-xl font-semibold transition-all shadow-md">
            <i class="fas fa-plus mr-2"></i>Tambah
        </a>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto p-6">
        @if($kendaraans->count() > 0)
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">No. Plat</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Nama Pemilik</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Merk</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Jenis</th>
                        <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Tahun</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-slate-600">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kendaraans as $kendaraan)
                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                        <td class="py-3 px-4 font-mono text-sm">{{ $kendaraan->no_plat }}</td>
                        <td class="py-3 px-4">{{ $kendaraan->nama_pemilik }}</td>
                        <td class="py-3 px-4">{{ $kendaraan->merk }}</td>
                        <td class="py-3 px-4">{{ $kendaraan->jenis }}</td>
                        <td class="py-3 px-4">{{ $kendaraan->tahun }}</td>
                        <td class="py-3 px-4 text-center">
                            <a href="{{ route('user.kendaraan.edit', $kendaraan->id) }}" 
                                class="text-emerald-600 hover:text-emerald-700 mr-3">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('user.kendaraan.destroy', $kendaraan->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600" 
                                    onclick="return confirm('Yakin hapus kendaraan ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="text-center py-12">
                <i class="fas fa-car-side text-5xl text-slate-300 mb-4"></i>
                <p class="text-slate-500">Belum ada kendaraan terdaftar</p>
                <a href="{{ route('user.kendaraan.create') }}" class="text-emerald-600 hover:text-emerald-700 mt-2 inline-block">
                    Tambah kendaraan sekarang
                </a>
            </div>
        @endif
    </div>
</div>
@endsection