@extends('layouts.operator')

@section('page-title', 'Hasil Uji')
@section('page-subtitle', 'Detail hasil pengujian kendaraan')

@section('content')
<div class="max-w-3xl space-y-5">

    <a href="{{ route('operator.antrian') }}"
        class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
        <i class="fas fa-arrow-left text-xs"></i> Kembali ke Antrian
    </a>

    @if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl text-sm">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    {{-- Hasil Akhir Banner --}}
    @if($pendaftaran->hasilAkhir)
    @php $h = $pendaftaran->hasilAkhir; @endphp
    <div class="rounded-2xl p-6 text-center {{ $h->hasil === 'lulus' ? 'bg-emerald-500' : 'bg-red-500' }}">
        <i class="fas {{ $h->hasil === 'lulus' ? 'fa-check-circle' : 'fa-times-circle' }} text-white text-4xl mb-2"></i>
        <p class="text-white text-2xl font-bold">{{ $h->hasil === 'lulus' ? 'LULUS' : 'TIDAK LULUS' }}</p>
        <p class="text-white/80 text-sm mt-1">
            Diuji oleh {{ $h->operator->name ?? '-' }} pada {{ $h->tanggal_uji->format('d/m/Y H:i') }}
        </p>
        @if($h->catatan)
        <p class="text-white/90 text-sm mt-2 italic">"{{ $h->catatan }}"</p>
        @endif
    </div>
    @endif

    {{-- Info Kendaraan --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-3">
            <h2 class="text-white font-bold">Informasi Kendaraan</h2>
        </div>
        <div class="p-6 grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">No. Plat</p>
                <p class="font-bold text-slate-800 font-mono text-base">{{ $pendaftaran->kendaraan->no_plat }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Pemilik</p>
                <p class="font-semibold text-slate-700">{{ $pendaftaran->kendaraan->nama_pemilik }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Merk / Jenis</p>
                <p class="font-semibold text-slate-700">{{ $pendaftaran->kendaraan->merk }} {{ $pendaftaran->kendaraan->jenis }} · {{ $pendaftaran->kendaraan->tahun }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Tanggal Uji</p>
                <p class="font-semibold text-slate-700">
                    {{ $pendaftaran->hasilAkhir?->tanggal_uji?->format('d/m/Y') ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Detail Per Item --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-3 border-b border-slate-100">
            <h3 class="font-bold text-slate-800">Detail Hasil Per Item Pengujian</h3>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($pendaftaran->hasilPengujians as $hasil)
            <div class="px-6 py-4 flex items-center justify-between gap-4">
                <div class="flex-1">
                    <p class="font-semibold text-slate-800 text-sm">
                        {{ $hasil->masterPengujian->nama_pengujian }}
                        @if($hasil->masterPengujian->parameter_detail)
                        <span class="text-slate-400 font-normal">— {{ $hasil->masterPengujian->parameter_detail }}</span>
                        @endif
                    </p>
                    <div class="flex gap-3 mt-0.5">
                        @if($hasil->nilai !== null)
                        <span class="text-xs text-slate-500">
                            Nilai: <b>{{ $hasil->nilai }} {{ $hasil->masterPengujian->satuan }}</b>
                        </span>
                        @endif
                        @if($hasil->keterangan)
                        <span class="text-xs text-slate-400">{{ $hasil->keterangan }}</span>
                        @endif
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold flex-shrink-0
                    {{ $hasil->status === 'lulus' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                    {{ $hasil->status === 'lulus' ? '✓ Lulus' : '✗ Tidak Lulus' }}
                </span>
            </div>
            @empty
            <p class="text-center text-slate-400 text-sm py-8">Belum ada data pengujian.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection