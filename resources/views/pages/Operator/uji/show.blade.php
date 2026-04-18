@extends('layouts.operator')

@section('page-title', 'Detail Hasil Uji')
@section('page-subtitle', 'Rincian pengujian per parameter')

@section('content')
<div class="max-w-3xl space-y-5">

    <a href="{{ route('operator.laporan') }}"
        class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
        <i class="fas fa-arrow-left text-xs"></i> Kembali
    </a>

    {{-- Info kendaraan --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <div class="flex items-center gap-4 mb-5">
            <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                <i class="fas fa-car text-blue-600 text-xl"></i>
            </div>
            <div class="flex-1">
                <p class="font-bold text-slate-800 font-mono text-lg">{{ $hasil->kendaraan->no_plat ?? '-' }}</p>
                <p class="text-sm text-slate-500">
                    {{ $hasil->kendaraan->merk ?? '-' }} {{ $hasil->kendaraan->jenis ?? '' }}
                    · {{ $hasil->kendaraan->nama_pemilik ?? '' }}
                </p>
            </div>
            <span class="px-4 py-2 rounded-xl text-sm font-bold
                {{ $hasil->hasil === 'lulus' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                <i class="fas {{ $hasil->hasil === 'lulus' ? 'fa-award' : 'fa-ban' }} mr-1"></i>
                {{ $hasil->hasil === 'lulus' ? 'Lulus' : 'Tidak Lulus' }}
            </span>
        </div>
        <div class="grid grid-cols-3 gap-4 text-sm">
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Tanggal Uji</p>
                <p class="font-semibold text-slate-700">
                    {{ $hasil->tanggal_uji ? \Carbon\Carbon::parse($hasil->tanggal_uji)->format('d/m/Y H:i') : '-' }}
                </p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Operator</p>
                <p class="font-semibold text-slate-700">{{ $hasil->operator->name ?? '-' }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Catatan</p>
                <p class="font-semibold text-slate-700">{{ $hasil->catatan ?? '-' }}</p>
            </div>
        </div>
    </div>

    {{-- Detail per parameter --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-3 border-b border-slate-100">
            <h3 class="font-bold text-slate-800">Detail Per Parameter</h3>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($hasil->pendaftaran->hasilPengujians as $item)
            <div class="px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="font-semibold text-slate-800 text-sm">
                        {{ $item->masterPengujian->nama_pengujian ?? '-' }}
                    </p>
                    <div class="flex items-center gap-3 mt-1">
                        @if($item->nilai !== null)
                        <span class="text-xs text-slate-500">
                            Nilai: <span class="font-semibold text-slate-700">{{ $item->nilai }}
                                {{ $item->masterPengujian->satuan ?? '' }}</span>
                        </span>
                        @endif
                        @if($item->keterangan)
                        <span class="text-xs text-slate-400">· {{ $item->keterangan }}</span>
                        @endif
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold
                    {{ $item->status === 'lulus' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $item->status === 'lulus' ? 'Lulus' : 'Tidak Lulus' }}
                </span>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-slate-400 text-sm">
                Tidak ada data detail pengujian
            </div>
            @endforelse
        </div>
    </div>

</div>
@endsection