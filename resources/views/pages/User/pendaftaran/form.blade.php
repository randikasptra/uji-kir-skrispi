@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- Step indicator --}}
    <div class="flex items-center gap-3">
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-full bg-emerald-200 text-emerald-700 text-sm font-bold flex items-center justify-center">
                <i class="fas fa-check text-xs"></i>
            </span>
            <span class="text-sm text-emerald-600">Pilih Kendaraan</span>
        </div>
        <div class="flex-1 h-px bg-emerald-300"></div>
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-full bg-emerald-600 text-white text-sm font-bold flex items-center justify-center">2</span>
            <span class="text-sm font-semibold text-emerald-700">Upload Dokumen</span>
        </div>
    </div>

    @if($errors->any())
    <div class="p-4 bg-red-50 border border-red-200 rounded-xl">
        <p class="text-red-700 font-semibold text-sm mb-1">Terdapat kesalahan:</p>
        <ul class="text-red-600 text-sm list-disc list-inside">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('user.pendaftaran.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <input type="hidden" name="kendaraan_id" value="{{ $kendaraan->id }}">

        {{-- Info kendaraan --}}
        <div class="bg-white rounded-2xl shadow-md border border-slate-100 p-5">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Kendaraan dipilih</p>
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                    <i class="fas fa-car text-emerald-600"></i>
                </div>
                <div class="flex-1">
                    <p class="font-bold text-slate-800 font-mono">{{ $kendaraan->no_plat }}</p>
                    <p class="text-sm text-slate-500">{{ $kendaraan->merk }} {{ $kendaraan->jenis }} · {{ $kendaraan->tahun }}</p>
                </div>
                <span class="text-xs font-semibold px-2 py-1 rounded-full
                    {{ $kendaraan->vehicle_type === 'baru' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">
                    {{ $kendaraan->vehicle_type === 'baru' ? 'Kendaraan Baru' : 'Kendaraan Lama' }}
                </span>
            </div>
        </div>

        {{-- Tambah setelah vehicle_type --}}
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                <i class="fas fa-gas-pump mr-2 text-emerald-500"></i>Bahan Bakar
            </label>
            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="bahan_bakar" value="bensin"
                        class="sr-only peer"
                        {{ old('bahan_bakar', $kendaraan->bahan_bakar ?? 'bensin') === 'bensin' ? 'checked' : '' }}>
                    <div class="p-4 border-2 border-slate-200 rounded-xl peer-checked:border-emerald-400 peer-checked:bg-emerald-50 transition text-center">
                        <i class="fas fa-gas-pump text-emerald-500 text-lg mb-1 block"></i>
                        <p class="text-xs font-bold text-slate-700">Bensin</p>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="bahan_bakar" value="diesel"
                        class="sr-only peer"
                        {{ old('bahan_bakar', $kendaraan->bahan_bakar ?? '') === 'diesel' ? 'checked' : '' }}>
                    <div class="p-4 border-2 border-slate-200 rounded-xl peer-checked:border-orange-400 peer-checked:bg-orange-50 transition text-center">
                        <i class="fas fa-oil-can text-orange-500 text-lg mb-1 block"></i>
                        <p class="text-xs font-bold text-slate-700">Diesel / Solar</p>
                    </div>
                </label>
            </div>
            @error('bahan_bakar')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Dokumen --}}
        <div class="bg-white rounded-2xl shadow-md border border-slate-100 p-6 space-y-5">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Upload dokumen</p>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    KTP <span class="text-red-500">*</span>
                </label>
                <input type="file" name="ktp" accept=".jpg,.jpeg,.png,.pdf"
                    class="w-full text-sm text-slate-600 border border-slate-300 rounded-lg p-2" required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    STNK <span class="text-red-500">*</span>
                </label>
                <input type="file" name="stnk" accept=".jpg,.jpeg,.png,.pdf"
                    class="w-full text-sm text-slate-600 border border-slate-300 rounded-lg p-2" required>
            </div>

            @if($kendaraan->vehicle_type === 'baru')
            <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl">
                <p class="text-blue-700 text-xs font-bold uppercase tracking-wider mb-3">Dokumen kendaraan baru</p>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    SRUT <span class="text-red-500">*</span>
                </label>
                <input type="file" name="srut" accept=".jpg,.jpeg,.png,.pdf"
                    class="w-full text-sm text-slate-600 border border-slate-300 rounded-lg p-2" required>
            </div>
            @else
            <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
                <p class="text-yellow-700 text-xs font-bold uppercase tracking-wider mb-3">Dokumen kendaraan lama</p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Kartu Uji <span class="text-red-500">*</span>
                        </label>
                        <input type="file" name="kartu_uji" accept=".jpg,.jpeg,.png,.pdf"
                            class="w-full text-sm text-slate-600 border border-slate-300 rounded-lg p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Sertifikat Uji <span class="text-red-500">*</span>
                        </label>
                        <input type="file" name="sertifikat_uji" accept=".jpg,.jpeg,.png,.pdf"
                            class="w-full text-sm text-slate-600 border border-slate-300 rounded-lg p-2" required>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('user.pendaftaran.create') }}"
                class="px-5 py-2 text-sm text-slate-500 hover:text-slate-700 border border-slate-200 rounded-lg">
                ← Kembali
            </a>
            <button type="submit"
                class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 rounded-lg transition text-sm">
                Kirim Pendaftaran
            </button>
        </div>
    </form>

</div>
@endsection