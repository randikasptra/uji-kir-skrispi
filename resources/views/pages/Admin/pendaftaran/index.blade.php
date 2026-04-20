@extends('layouts.admin')

@section('page-title', 'Kelola Pendaftaran')
@section('page-subtitle', 'Review dan approve pendaftaran uji KIR')

@section('content')
<div class="space-y-5">

    {{-- Notif --}}
    @if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    {{-- Filter & Search --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">

        {{-- Header filter + tombol offline --}}
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
            <h3 class="font-bold text-slate-700 text-sm">Filter Pendaftaran</h3>
            <a href="{{ route('admin.pendaftaran.offline.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition flex items-center gap-2">
                <i class="fas fa-plus"></i> Daftar Offline
            </a>
        </div>

        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari no. plat atau nama pemilik..."
                class="flex-1 min-w-48 px-4 py-2 border border-slate-200 rounded-xl text-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">

            <select name="status" class="px-4 py-2 border border-slate-200 rounded-xl text-sm focus:border-emerald-400">
                @foreach(['semua'=>'Semua Status','menunggu'=>'Menunggu','disetujui'=>'Disetujui','ditolak'=>'Ditolak','proses'=>'Proses','lulus'=>'Lulus','tidak_lulus'=>'Tidak Lulus'] as $val => $label)
                <option value="{{ $val }}" {{ request('status', 'semua') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>

            <button type="submit"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-xl text-sm font-semibold transition">
                <i class="fas fa-search mr-1"></i> Cari
            </button>
            @if(request('search') || request('status'))
            <a href="{{ route('admin.pendaftaran.index') }}"
                class="px-4 py-2 border border-slate-200 rounded-xl text-sm text-slate-500 hover:bg-slate-50">
                Reset
            </a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            @if($pendaftarans->isEmpty())
            <div class="text-center py-16">
                <i class="fas fa-clipboard text-4xl text-slate-300 mb-3"></i>
                <p class="text-slate-500">Tidak ada data pendaftaran</p>
            </div>
            @else
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">No. Plat</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Pemilik</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Jenis</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Jalur</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($pendaftarans as $p)
                    @php
                    $statusConfig = [
                        'menunggu'    => ['bg'=>'bg-yellow-100', 'text'=>'text-yellow-700', 'label'=>'Menunggu'],
                        'disetujui'   => ['bg'=>'bg-emerald-100','text'=>'text-emerald-700','label'=>'Disetujui'],
                        'ditolak'     => ['bg'=>'bg-red-100',    'text'=>'text-red-700',    'label'=>'Ditolak'],
                        'proses'      => ['bg'=>'bg-blue-100',   'text'=>'text-blue-700',   'label'=>'Proses'],
                        'lulus'       => ['bg'=>'bg-green-100',  'text'=>'text-green-700',  'label'=>'Lulus'],
                        'tidak_lulus' => ['bg'=>'bg-red-100',    'text'=>'text-red-700',    'label'=>'Tidak Lulus'],
                    ];
                    $s = $statusConfig[$p->status] ?? ['bg'=>'bg-gray-100','text'=>'text-gray-700','label'=>$p->status];
                    @endphp
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-mono font-bold text-sm text-slate-800">
                            {{ $p->kendaraan->no_plat ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $p->kendaraan->nama_pemilik ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-xs font-semibold px-2 py-1 rounded-full
                                {{ $p->kendaraan->vehicle_type === 'baru' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $p->kendaraan->vehicle_type === 'baru' ? 'Uji Baru' : 'Perpanjangan' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            <i class="fas {{ $p->jalur === 'online' ? 'fa-wifi' : 'fa-walking' }} mr-1 text-emerald-500"></i>
                            {{ ucfirst($p->jalur) }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            {{ $p->tanggal_daftar ? $p->tanggal_daftar->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-bold {{ $s['bg'] }} {{ $s['text'] }}">
                                {{ $s['label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.pendaftaran.show', $p->id) }}"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $pendaftarans->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection