@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">

    {{-- Back --}}
    <a href="{{ route('user.pendaftaran.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
        <i class="fas fa-arrow-left text-xs"></i> Kembali
    </a>

    {{-- Status banner --}}
    @php
        $statusConfig = [
            'menunggu'    => ['label' => 'Menunggu Review', 'bg' => 'bg-yellow-100',  'text' => 'text-yellow-700',  'border' => 'border-yellow-300', 'icon' => 'fa-clock'],
            'disetujui'   => ['label' => 'Disetujui',       'bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'border' => 'border-emerald-300','icon' => 'fa-check-circle'],
            'ditolak'     => ['label' => 'Ditolak',         'bg' => 'bg-red-100',     'text' => 'text-red-700',     'border' => 'border-red-300',    'icon' => 'fa-times-circle'],
            'proses'      => ['label' => 'Sedang Diuji',    'bg' => 'bg-blue-100',    'text' => 'text-blue-700',    'border' => 'border-blue-300',   'icon' => 'fa-spinner'],
            'lulus'       => ['label' => 'Lulus',           'bg' => 'bg-green-100',   'text' => 'text-green-700',   'border' => 'border-green-300',  'icon' => 'fa-award'],
            'tidak_lulus' => ['label' => 'Tidak Lulus',     'bg' => 'bg-red-100',     'text' => 'text-red-700',     'border' => 'border-red-300',    'icon' => 'fa-ban'],
        ];
        $s = $statusConfig[$pendaftaran->status] ?? ['label' => $pendaftaran->status, 'bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'border' => 'border-gray-300', 'icon' => 'fa-circle'];
    @endphp

    <div class="p-4 {{ $s['bg'] }} {{ $s['border'] }} border rounded-2xl flex items-center gap-3">
        <i class="fas {{ $s['icon'] }} text-xl {{ $s['text'] }}"></i>
        <div>
            <p class="font-bold {{ $s['text'] }}">{{ $s['label'] }}</p>
            @if($pendaftaran->status === 'disetujui')
            <p class="text-sm {{ $s['text'] }}">Silakan datang ke lokasi uji KIR untuk antri.</p>
            @elseif($pendaftaran->status === 'ditolak' && $pendaftaran->catatan_admin)
            <p class="text-sm {{ $s['text'] }}">Alasan: {{ $pendaftaran->catatan_admin }}</p>
            @endif
        </div>
    </div>

    {{-- Info kendaraan --}}
    <div class="bg-white rounded-2xl shadow-md border border-slate-100 overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-3">
            <h2 class="text-white font-bold">Detail Pendaftaran</h2>
        </div>
        <div class="p-6 grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">No. Plat</p>
                <p class="font-bold text-slate-800 font-mono">{{ $pendaftaran->kendaraan->no_plat ?? '-' }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Merk & Jenis</p>
                <p class="font-semibold text-slate-700">{{ $pendaftaran->kendaraan->merk ?? '-' }} {{ $pendaftaran->kendaraan->jenis ?? '' }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Tanggal Daftar</p>
                <p class="font-semibold text-slate-700">
                    {{ $pendaftaran->tanggal_daftar ? $pendaftaran->tanggal_daftar->format('d/m/Y') : '-' }}
                </p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Jalur</p>
                <p class="font-semibold text-slate-700">
                    <i class="fas {{ $pendaftaran->jalur === 'online' ? 'fa-wifi' : 'fa-walking' }} mr-1 text-emerald-500"></i>
                    {{ ucfirst($pendaftaran->jalur) }}
                </p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Jenis Kendaraan</p>
                <span class="text-xs font-semibold px-2 py-1 rounded-full
                    {{ $pendaftaran->kendaraan->vehicle_type === 'baru' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">
                    {{ $pendaftaran->kendaraan->vehicle_type === 'baru' ? 'Kendaraan Baru' : 'Kendaraan Lama' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Dokumen --}}
    <div class="bg-white rounded-2xl shadow-md border border-slate-100 overflow-hidden">
        <div class="px-6 py-3 border-b border-slate-100">
            <h3 class="font-bold text-slate-800">Dokumen Dilampirkan</h3>
        </div>
        <div class="p-6 space-y-3">
            @php
                $docLabels = [
                    'ktp'            => ['label' => 'KTP',            'icon' => 'fa-id-card'],
                    'stnk'           => ['label' => 'STNK',           'icon' => 'fa-file-alt'],
                    'srut'           => ['label' => 'SRUT',           'icon' => 'fa-file-certificate'],
                    'kartu_uji'      => ['label' => 'Kartu Uji',      'icon' => 'fa-address-card'],
                    'sertifikat_uji' => ['label' => 'Sertifikat Uji', 'icon' => 'fa-certificate'],
                ];
            @endphp

            @forelse($pendaftaran->documents as $doc)
            <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <i class="fas {{ $docLabels[$doc->document_type]['icon'] ?? 'fa-file' }} text-emerald-600 text-sm"></i>
                    </div>
                    <p class="text-sm font-semibold text-slate-700">
                        {{ $docLabels[$doc->document_type]['label'] ?? strtoupper($doc->document_type) }}
                    </p>
                </div>
                <a href="{{ Storage::url($doc->file_path) }}" target="_blank"
                   class="text-xs text-emerald-600 hover:text-emerald-700 font-semibold">
                    Lihat <i class="fas fa-external-link-alt ml-1"></i>
                </a>
            </div>
            @empty
            <p class="text-slate-400 text-sm text-center py-4">Belum ada dokumen dilampirkan.</p>
            @endforelse
        </div>
    </div>

    {{-- Hasil uji (jika sudah ada) --}}
    @if($pendaftaran->hasilAkhir)
    <div class="bg-white rounded-2xl shadow-md border border-slate-100 overflow-hidden">
        <div class="px-6 py-3 border-b border-slate-100">
            <h3 class="font-bold text-slate-800">Hasil Uji KIR</h3>
        </div>
        <div class="p-6 grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Tanggal Uji</p>
                <p class="font-semibold text-slate-700">
                    {{ $pendaftaran->hasilAkhir->tanggal_uji ? \Carbon\Carbon::parse($pendaftaran->hasilAkhir->tanggal_uji)->format('d/m/Y') : '-' }}
                </p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Hasil</p>
                <span class="px-3 py-1 rounded-full text-xs font-bold
                    {{ $pendaftaran->hasilAkhir->hasil === 'lulus' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $pendaftaran->hasilAkhir->hasil === 'lulus' ? 'Lulus' : 'Tidak Lulus' }}
                </span>
            </div>
            @if($pendaftaran->hasilAkhir->catatan)
            <div class="col-span-2">
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Catatan</p>
                <p class="text-slate-700">{{ $pendaftaran->hasilAkhir->catatan }}</p>
            </div>
            @endif
        </div>
    </div>
    @endif

</div>
@endsection