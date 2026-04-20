@extends('layouts.admin')

@section('page-title', 'Detail Pendaftaran')
@section('page-subtitle', 'Review dokumen dan ambil keputusan')

@section('content')
<div class="max-w-3xl space-y-5">

    @if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    <a href="{{ route('admin.pendaftaran.index') }}"
       class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
        <i class="fas fa-arrow-left text-xs"></i> Kembali
    </a>

    {{-- Info kendaraan --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-3">
            <h2 class="text-white font-bold">Informasi Kendaraan & Pendaftar</h2>
        </div>
        <div class="p-6 grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">No. Plat</p>
                <p class="font-bold text-slate-800 font-mono text-base">{{ $pendaftaran->kendaraan->no_plat ?? '-' }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Nama Pemilik</p>
                <p class="font-semibold text-slate-700">{{ $pendaftaran->kendaraan->nama_pemilik ?? '-' }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Merk & Jenis</p>
                <p class="font-semibold text-slate-700">
                    {{ $pendaftaran->kendaraan->merk ?? '-' }} {{ $pendaftaran->kendaraan->jenis ?? '' }}
                    · {{ $pendaftaran->kendaraan->tahun ?? '' }}
                </p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Jenis Uji</p>
                <span class="text-xs font-semibold px-2 py-1 rounded-full
                    {{ $pendaftaran->kendaraan->vehicle_type === 'baru' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">
                    {{ $pendaftaran->kendaraan->vehicle_type === 'baru' ? 'Uji Baru' : 'Perpanjangan' }}
                </span>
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
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Email Pendaftar</p>
                <p class="font-semibold text-slate-700">{{ $pendaftaran->kendaraan->user->email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Status Saat Ini</p>
                @php
                    $statusConfig = [
                        'menunggu'    => ['bg'=>'bg-yellow-100', 'text'=>'text-yellow-700', 'label'=>'Menunggu Review'],
                        'disetujui'   => ['bg'=>'bg-emerald-100','text'=>'text-emerald-700','label'=>'Disetujui'],
                        'ditolak'     => ['bg'=>'bg-red-100',    'text'=>'text-red-700',    'label'=>'Ditolak'],
                        'proses'      => ['bg'=>'bg-blue-100',   'text'=>'text-blue-700',   'label'=>'Sedang Diuji'],
                        'lulus'       => ['bg'=>'bg-green-100',  'text'=>'text-green-700',  'label'=>'Lulus'],
                        'tidak_lulus' => ['bg'=>'bg-red-100',    'text'=>'text-red-700',    'label'=>'Tidak Lulus'],
                    ];
                    $s = $statusConfig[$pendaftaran->status] ?? ['bg'=>'bg-gray-100','text'=>'text-gray-700','label'=>$pendaftaran->status];
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $s['bg'] }} {{ $s['text'] }}">
                    {{ $s['label'] }}
                </span>
            </div>
        </div>
    </div>

    {{-- Dokumen --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-3 border-b border-slate-100">
            <h3 class="font-bold text-slate-800">Dokumen Dilampirkan</h3>
        </div>
        <div class="p-6 space-y-3">
            @php
                $docLabels = [
                    'ktp'            => ['label'=>'KTP',            'icon'=>'fa-id-card'],
                    'stnk'           => ['label'=>'STNK',           'icon'=>'fa-file-alt'],
                    'srut'           => ['label'=>'SRUT',           'icon'=>'fa-file-contract'],
                    'kartu_uji'      => ['label'=>'Kartu Uji',      'icon'=>'fa-address-card'],
                    'sertifikat_uji' => ['label'=>'Sertifikat Uji', 'icon'=>'fa-certificate'],
                ];
            @endphp
            @forelse($pendaftaran->documents as $doc)
            <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <i class="fas {{ $docLabels[$doc->document_type]['icon'] ?? 'fa-file' }} text-emerald-600 text-sm"></i>
                    </div>
                    <p class="text-sm font-semibold text-slate-700">
                        {{ $docLabels[$doc->document_type]['label'] ?? strtoupper($doc->document_type) }}
                    </p>
                </div>
                <a href="{{ Storage::url($doc->file_path) }}" target="_blank"
                   class="text-xs bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-3 py-1.5 rounded-lg transition">
                    <i class="fas fa-eye mr-1"></i> Lihat
                </a>
            </div>
            @empty
            <p class="text-slate-400 text-sm text-center py-4">Tidak ada dokumen.</p>
            @endforelse
        </div>
    </div>

    {{-- Action: hanya tampil kalau masih menunggu --}}
    @if($pendaftaran->status === 'menunggu')
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h3 class="font-bold text-slate-800 mb-4">Ambil Keputusan</h3>
        <div class="grid grid-cols-2 gap-4">

            {{-- Approve --}}
            <form action="{{ route('admin.pendaftaran.approve', $pendaftaran->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan (opsional)</label>
                    <textarea name="catatan_admin" rows="2"
                              class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:border-emerald-400"
                              placeholder="Catatan untuk user..."></textarea>
                </div>
                <button type="submit"
                        onclick="return confirm('Setujui pendaftaran ini?')"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-xl transition">
                    <i class="fas fa-check mr-2"></i>Setujui Pendaftaran
                </button>
            </form>

            {{-- Tolak --}}
            <form action="{{ route('admin.pendaftaran.tolak', $pendaftaran->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                        Alasan penolakan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="catatan_admin" rows="2"
                              class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:border-red-400"
                              placeholder="Jelaskan alasan penolakan..." required></textarea>
                </div>
                <button type="submit"
                        onclick="return confirm('Tolak pendaftaran ini?')"
                        class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-2.5 rounded-xl transition">
                    <i class="fas fa-times mr-2"></i>Tolak Pendaftaran
                </button>
            </form>

        </div>
    </div>
    @endif

    {{-- Catatan admin jika sudah diproses --}}
    @if($pendaftaran->catatan_admin && $pendaftaran->status !== 'menunggu')
    <div class="p-4 {{ $pendaftaran->status === 'ditolak' ? 'bg-red-50 border-red-200' : 'bg-emerald-50 border-emerald-200' }} border rounded-xl">
        <p class="text-xs font-bold {{ $pendaftaran->status === 'ditolak' ? 'text-red-600' : 'text-emerald-600' }} mb-1">
            Catatan Admin:
        </p>
        <p class="text-sm {{ $pendaftaran->status === 'ditolak' ? 'text-red-700' : 'text-emerald-700' }}">
            {{ $pendaftaran->catatan_admin }}
        </p>
    </div>
    @endif

</div>
@endsection