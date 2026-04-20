{{-- resources/views/pages/user/kendaraan/form.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">

        <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-4">
            <h1 class="text-white font-bold text-xl">
                {{ isset($kendaraan) ? 'Edit Kendaraan' : 'Tambah Kendaraan Baru' }}
            </h1>
            <p class="text-emerald-100 text-sm mt-1">Lengkapi data kendaraan Anda</p>
        </div>

        <form action="{{ isset($kendaraan) ? route('user.kendaraan.update', $kendaraan->id) : route('user.kendaraan.store') }}"
            method="POST" class="p-6 space-y-5">
            @csrf
            @if(isset($kendaraan))
            @method('PUT')
            @endif

            {{-- No Plat --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    <i class="fas fa-id-card mr-2 text-emerald-500"></i>Nomor Plat
                </label>
                <input type="text" name="no_plat"
                    value="{{ old('no_plat', $kendaraan->no_plat ?? '') }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 transition-all uppercase"
                    placeholder="Contoh: D 1234 ABC" required>
                @error('no_plat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nama Pemilik --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    <i class="fas fa-user mr-2 text-emerald-500"></i>Nama Pemilik
                </label>
                <input type="text" name="nama_pemilik"
                    value="{{ old('nama_pemilik', $kendaraan->nama_pemilik ?? '') }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 transition-all"
                    placeholder="Nama lengkap pemilik kendaraan" required>
                @error('nama_pemilik')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    <i class="fas fa-map-marker-alt mr-2 text-emerald-500"></i>Alamat
                </label>
                <textarea name="alamat"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 transition-all"
                    rows="3" placeholder="Alamat lengkap pemilik">{{ old('alamat', $kendaraan->alamat ?? '') }}</textarea>
                @error('alamat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Merk --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    <i class="fas fa-car mr-2 text-emerald-500"></i>Merk
                </label>
                <select name="merk"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    required>
                    <option value="">Pilih Merk</option>
                    @foreach(['TOYOTA','HONDA','SUZUKI','DAIHATSU','MITSUBISHI','NISSAN','ISUZU','HYUNDAI','KIA','BMW','MERCEDES','LAINNYA'] as $merk)
                    <option value="{{ $merk }}"
                        {{ old('merk', $kendaraan->merk ?? '') == $merk ? 'selected' : '' }}>
                        {{ $merk }}
                    </option>
                    @endforeach
                </select>
                @error('merk')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jenis --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    <i class="fas fa-truck mr-2 text-emerald-500"></i>Jenis Kendaraan
                </label>
                <select name="jenis"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    required>
                    <option value="">Pilih Jenis</option>
                    @foreach(['PENUMPANG','BUS','TRUCK RINGAN','TRUCK BERAT','PICK UP'] as $jenis)
                    <option value="{{ $jenis }}"
                        {{ old('jenis', $kendaraan->jenis ?? '') == $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>
                    @endforeach
                </select>
                @error('jenis')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tahun --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    <i class="fas fa-calendar-alt mr-2 text-emerald-500"></i>Tahun Pembuatan
                </label>
                <input type="number" name="tahun"
                    value="{{ old('tahun', $kendaraan->tahun ?? '') }}"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 transition-all"
                    placeholder="Contoh: 2020" min="1980" max="{{ date('Y') }}" required>
                @error('tahun')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Vehicle Type --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    <i class="fas fa-tag mr-2 text-emerald-500"></i>Status Uji KIR
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="relative cursor-pointer">
                        <input type="radio" name="vehicle_type" value="lama"
                            class="sr-only peer"
                            {{ old('vehicle_type', $kendaraan->vehicle_type ?? '') === 'lama' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-slate-200 rounded-xl peer-checked:border-yellow-400 peer-checked:bg-yellow-50 transition-all">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-yellow-100 flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-rotate text-yellow-600"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800 text-sm">Perpanjangan</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Sudah pernah uji KIR</p>
                                </div>
                            </div>
                        </div>
                    </label>

                    <label class="relative cursor-pointer">
                        <input type="radio" name="vehicle_type" value="baru"
                            class="sr-only peer"
                            {{ old('vehicle_type', $kendaraan->vehicle_type ?? '') === 'baru' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-slate-200 rounded-xl peer-checked:border-blue-400 peer-checked:bg-blue-50 transition-all">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-star text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800 text-sm">Uji Baru</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Belum pernah uji KIR</p>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>
                @error('vehicle_type')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Bahan Bakar --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    <i class="fas fa-gas-pump mr-2 text-emerald-500"></i>Bahan Bakar
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="relative cursor-pointer">
                        <input type="radio" name="bahan_bakar" value="bensin"
                            class="sr-only peer"
                            {{ old('bahan_bakar', $kendaraan->bahan_bakar ?? '') === 'bensin' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-slate-200 rounded-xl peer-checked:border-emerald-400 peer-checked:bg-emerald-50 transition-all text-center">
                            <i class="fas fa-gas-pump text-emerald-500 text-lg mb-1 block"></i>
                            <p class="text-xs font-bold text-slate-700">Bensin</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer">
                        <input type="radio" name="bahan_bakar" value="diesel"
                            class="sr-only peer"
                            {{ old('bahan_bakar', $kendaraan->bahan_bakar ?? '') === 'diesel' ? 'checked' : '' }}>
                        <div class="p-4 border-2 border-slate-200 rounded-xl peer-checked:border-orange-400 peer-checked:bg-orange-50 transition-all text-center">
                            <i class="fas fa-oil-can text-orange-500 text-lg mb-1 block"></i>
                            <p class="text-xs font-bold text-slate-700">Diesel / Solar</p>
                        </div>
                    </label>
                </div>
                @error('bahan_bakar')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Buttons --}}
            <div class="flex gap-3 pt-2">
                <a href="{{ route('user.kendaraan.index') }}"
                    class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition-all">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white font-semibold py-3 rounded-xl transition-all shadow-md">
                    <i class="fas fa-save mr-2"></i>
                    {{ isset($kendaraan) ? 'Update' : 'Simpan' }}
                </button>
            </div>

        </form>
    </div>
</div>
@endsection