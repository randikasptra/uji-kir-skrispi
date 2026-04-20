@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- Step indicator --}}
    <div class="flex items-center gap-3">
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-full bg-emerald-600 text-white text-sm font-bold flex items-center justify-center">1</span>
            <span class="text-sm font-semibold text-emerald-700">Pilih Kendaraan</span>
        </div>
        <div class="flex-1 h-px bg-slate-200"></div>
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-full bg-slate-200 text-slate-500 text-sm font-bold flex items-center justify-center">2</span>
            <span class="text-sm text-slate-400">Upload Dokumen</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-md border border-slate-100 overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-4">
            <h1 class="text-white font-bold text-xl">Pilih Kendaraan</h1>
            <p class="text-emerald-100 text-sm mt-1">Pilih kendaraan yang ingin diuji KIR</p>
        </div>

        <div class="p-6">
            @if($kendaraans->isEmpty())
            <div class="text-center py-10">
                <i class="fas fa-car text-4xl text-slate-300 mb-3"></i>
                <p class="text-slate-500">Belum ada kendaraan terdaftar.</p>
                <a href="{{ route('user.kendaraan.create') }}"
                   class="inline-block mt-3 bg-emerald-600 text-white text-sm font-semibold px-5 py-2 rounded-lg hover:bg-emerald-700">
                    Tambah Kendaraan
                </a>
            </div>
            @else
            <div class="space-y-3">
                @foreach($kendaraans as $k)
                <a href="{{ route('user.pendaftaran.form', $k->id) }}"
                   class="flex items-center justify-between p-4 border border-slate-200 rounded-xl hover:border-emerald-400 hover:bg-emerald-50 transition group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center group-hover:bg-emerald-600 transition">
                            <i class="fas fa-car text-emerald-600 group-hover:text-white transition"></i>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 font-mono">{{ $k->no_plat }}</p>
                            <p class="text-sm text-slate-500">{{ $k->merk }} {{ $k->jenis }} · {{ $k->tahun }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-semibold px-2 py-1 rounded-full
                            {{ $k->vehicle_type === 'baru' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $k->vehicle_type === 'baru' ? 'Kendaraan Baru' : 'Kendaraan Lama' }}
                        </span>
                        <i class="fas fa-chevron-right text-slate-400 group-hover:text-emerald-600 transition text-sm"></i>
                    </div>
                </a>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('user.pendaftaran.index') }}" class="text-sm text-slate-500 hover:text-slate-700">
            ← Kembali ke daftar pendaftaran
        </a>
    </div>

</div>
@endsection