@extends('layouts.app')

@section('content')
<div class="space-y-4">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Status Pendaftaran</h2>
            <p class="text-sm text-slate-500 mt-0.5">Lacak semua pendaftaran uji KIR Anda</p>
        </div>
        <a href="{{ route('user.pendaftaran.create') }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
            + Daftar Uji KIR
        </a>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl">
        <div class="flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl">
        <div class="flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    </div>
    @endif

    @if($pendaftarans->isEmpty())
    <div class="bg-white rounded-2xl shadow-md border border-slate-100 p-16 text-center">
        <i class="fas fa-clipboard text-5xl text-slate-300 mb-4"></i>
        <p class="text-slate-500 font-medium">Belum ada pendaftaran uji KIR</p>
        <p class="text-slate-400 text-sm mt-1">Daftarkan kendaraan Anda untuk memulai uji KIR</p>
        <a href="{{ route('user.pendaftaran.create') }}"
           class="inline-block mt-5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-6 py-2 rounded-lg transition">
            Daftar Sekarang
        </a>
    </div>
    @else

    {{-- Filter --}}
    <div class="flex gap-2 flex-wrap">
        @php
            $statuses = [
                'semua'       => 'Semua',
                'menunggu'    => 'Menunggu',
                'disetujui'   => 'Disetujui',
                'ditolak'     => 'Ditolak',
                'proses'      => 'Sedang Diuji',
                'lulus'       => 'Lulus',
                'tidak_lulus' => 'Tidak Lulus',
            ];
            $activeFilter = request('status', 'semua');
        @endphp
        @foreach($statuses as $key => $label)
        <a href="{{ request()->fullUrlWithQuery(['status' => $key]) }}"
           class="px-3 py-1 rounded-full text-xs font-semibold border transition
               {{ $activeFilter === $key ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-600 border-slate-200 hover:border-emerald-400' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    {{-- Cards --}}
    <div class="space-y-3">
        @foreach($pendaftarans as $p)
        @php
            $statusConfig = [
                'menunggu'    => ['label' => 'Menunggu Review', 'bg' => 'bg-yellow-100',  'text' => 'text-yellow-700',  'icon' => 'fa-clock'],
                'disetujui'   => ['label' => 'Disetujui',       'bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'icon' => 'fa-check-circle'],
                'ditolak'     => ['label' => 'Ditolak',         'bg' => 'bg-red-100',     'text' => 'text-red-700',     'icon' => 'fa-times-circle'],
                'proses'      => ['label' => 'Sedang Diuji',    'bg' => 'bg-blue-100',    'text' => 'text-blue-700',    'icon' => 'fa-spinner'],
                'lulus'       => ['label' => 'Lulus',           'bg' => 'bg-green-100',   'text' => 'text-green-700',   'icon' => 'fa-award'],
                'tidak_lulus' => ['label' => 'Tidak Lulus',     'bg' => 'bg-red-100',     'text' => 'text-red-700',     'icon' => 'fa-ban'],
            ];
            $s = $statusConfig[$p->status] ?? ['label' => $p->status, 'bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'icon' => 'fa-circle'];
        @endphp
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 hover:shadow-md transition">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center
                        {{ in_array($p->status, ['ditolak','tidak_lulus']) ? 'bg-red-100' : ($p->status === 'lulus' ? 'bg-green-100' : 'bg-emerald-100') }}">
                        <i class="fas fa-car text-xl
                            {{ in_array($p->status, ['ditolak','tidak_lulus']) ? 'text-red-500' : ($p->status === 'lulus' ? 'text-green-600' : 'text-emerald-600') }}"></i>
                    </div>
                    <div>
                        <p class="font-bold text-slate-800 font-mono">{{ $p->kendaraan->no_plat ?? '-' }}</p>
                        <p class="text-sm text-slate-500">{{ $p->kendaraan->merk ?? '-' }} {{ $p->kendaraan->jenis ?? '' }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">
                            <i class="fas fa-calendar-alt mr-1"></i>
                            Daftar: {{ $p->tanggal_daftar ? $p->tanggal_daftar->format('d/m/Y') : '-' }}
                        </p>
                    </div>
                </div>
                <div class="flex flex-col items-end gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $s['bg'] }} {{ $s['text'] }}">
                        <i class="fas {{ $s['icon'] }} mr-1"></i>{{ $s['label'] }}
                    </span>
                    <span class="text-xs text-slate-400">
                        <i class="fas {{ $p->jalur === 'online' ? 'fa-wifi' : 'fa-walking' }} mr-1"></i>
                        {{ ucfirst($p->jalur) }}
                    </span>
                    <a href="{{ route('user.pendaftaran.show', $p->id) }}"
                       class="text-emerald-600 hover:text-emerald-700 text-sm font-semibold mt-1">
                        Detail <i class="fas fa-chevron-right text-xs"></i>
                    </a>
                </div>
            </div>

            @if($p->status === 'ditolak' && $p->catatan_admin)
            <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-xs font-semibold text-red-600 mb-1">
                    <i class="fas fa-exclamation-triangle mr-1"></i>Alasan penolakan:
                </p>
                <p class="text-sm text-red-700">{{ $p->catatan_admin }}</p>
            </div>
            @endif

            @if($p->status === 'disetujui')
            <div class="mt-4 p-3 bg-emerald-50 border border-emerald-200 rounded-lg">
                <p class="text-sm text-emerald-700">
                    <i class="fas fa-info-circle mr-1"></i>
                    Dokumen disetujui. Silakan datang ke lokasi uji KIR untuk antri.
                </p>
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <div>{{ $pendaftarans->links() }}</div>
    @endif

</div>
@endsection