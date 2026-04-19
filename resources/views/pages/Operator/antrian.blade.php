@extends('layouts.operator')

@section('page-title', 'Antrian Uji')
@section('page-subtitle', 'Kendaraan yang siap diuji hari ini')

@section('content')
<div class="space-y-5">

    {{-- Scan Plat CTA --}}
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl p-6 flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <h3 class="text-white font-bold text-lg">Scan / Input Plat Nomor</h3>
            <p class="text-blue-200 text-sm">Gunakan kamera atau ketik plat nomor untuk langsung mulai pengujian</p>
        </div>
        <a href="{{ route('operator.scan-plat.index') }}" 
           class="bg-white text-blue-700 font-bold px-6 py-3 rounded-xl hover:bg-blue-50 transition flex items-center gap-2 flex-shrink-0">
            <i class="fas fa-camera"></i> Scan Plat
        </a>
    </div>

    {{-- List Antrian --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-800">Daftar Antrian</h3>
            <span class="text-xs bg-blue-100 text-blue-700 font-bold px-3 py-1 rounded-full">
                {{ $antrians->total() }} kendaraan
            </span>
        </div>

        @if($antrians->isEmpty())
        <div class="text-center py-16">
            <i class="fas fa-car text-4xl text-slate-300 mb-3"></i>
            <p class="text-slate-500">Tidak ada kendaraan dalam antrian</p>
        </div>
        @else
        <div class="divide-y divide-slate-100">
            @foreach($antrians as $p)
            <div class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-50 transition">
                <div class="flex items-center gap-4">
                    {{-- Nomor urut --}}
                    <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
                        <span class="text-blue-700 font-bold text-sm">{{ $loop->iteration }}</span>
                    </div>
                    <div>
                        <p class="font-bold text-slate-800 font-mono">{{ $p->kendaraan->no_plat }}</p>
                        <p class="text-sm text-slate-500">{{ $p->kendaraan->nama_pemilik }}</p>
                        <div class="flex gap-2 mt-0.5">
                            <span class="text-xs text-slate-400">
                                {{ $p->kendaraan->merk }} {{ $p->kendaraan->jenis }} · {{ $p->kendaraan->tahun }}
                            </span>
                            <span class="text-xs font-semibold px-1.5 py-0.5 rounded
                                {{ $p->kendaraan->vehicle_type === 'baru' ? 'bg-blue-100 text-blue-600' : 'bg-yellow-100 text-yellow-600' }}">
                                {{ $p->kendaraan->vehicle_type === 'baru' ? 'Baru' : 'Perpanjangan' }}
                            </span>
                            <span class="text-xs text-slate-400">
                                <i class="fas {{ $p->jalur === 'online' ? 'fa-wifi' : 'fa-walking' }} mr-1"></i>{{ ucfirst($p->jalur) }}
                            </span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('operator.uji.create', $p->id) }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition flex items-center gap-2 flex-shrink-0">
                    <i class="fas fa-play"></i> Mulai Uji
                </a>
            </div>
            @endforeach
        </div>
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $antrians->links() }}
        </div>
        @endif
    </div>

</div>
@endsection