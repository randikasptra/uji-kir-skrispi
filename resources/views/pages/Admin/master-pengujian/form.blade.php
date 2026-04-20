@extends('layouts.admin')

@section('page-title', isset($pengujian) ? 'Edit Item Uji' : 'Tambah Item Uji')
@section('page-subtitle', 'Kelola parameter uji KIR')

@section('content')
<div class="max-w-xl">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-4">
            <h2 class="text-white font-bold">
                {{ isset($pengujian) ? 'Edit Item Uji' : 'Tambah Item Uji Baru' }}
            </h2>
        </div>
        <form action="{{ isset($pengujian) ? route('admin.master-pengujian.update', $pengujian->id) : route('admin.master-pengujian.store') }}"
            method="POST" class="p-6 space-y-5">
            @csrf
            @if(isset($pengujian)) @method('PUT') @endif

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Nama Pengujian <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_pengujian"
                    value="{{ old('nama_pengujian', $pengujian->nama_pengujian ?? '') }}"
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100"
                    placeholder="Contoh: Uji Rem, Uji Emisi Gas Buang" required>
                @error('nama_pengujian')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Batas Minimum</label>
                    <input type="number" name="batas_minimum" step="0.01"
                        value="{{ old('batas_minimum', $pengujian->batas_minimum ?? '') }}"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:border-emerald-400"
                        placeholder="Contoh: 80">
                    @error('batas_minimum')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Satuan</label>
                    <input type="text" name="satuan"
                        value="{{ old('satuan', $pengujian->satuan ?? '') }}"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:border-emerald-400"
                        placeholder="Contoh: %, dB, mm">
                    @error('satuan')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan</label>
                <textarea name="keterangan" rows="3"
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:border-emerald-400"
                    placeholder="Keterangan tambahan...">{{ old('keterangan', $pengujian->keterangan ?? '') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.master-pengujian.index') }}"
                    class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition text-sm">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-xl transition text-sm">
                    <i class="fas fa-save mr-2"></i>
                    {{ isset($pengujian) ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection