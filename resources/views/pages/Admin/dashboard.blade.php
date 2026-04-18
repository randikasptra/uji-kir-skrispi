@extends('layouts.admin')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data sistem uji KIR hari ini')

@section('content')
<div class="space-y-6">

    {{-- Statistik --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @php
        $cards = [
        ['label' => 'Total User', 'value' => $statistics['total_users'], 'icon' => 'fa-users', 'color' => 'blue'],
        ['label' => 'Total Kendaraan', 'value' => $statistics['total_kendaraan'], 'icon' => 'fa-car', 'color' => 'emerald'],
        ['label' => 'Total Pengujian', 'value' => $statistics['total_pengujian'], 'icon' => 'fa-clipboard-check','color' => 'purple'],
        ['label' => 'Menunggu Review', 'value' => $statistics['pendaftaran_aktif'], 'icon' => 'fa-clock', 'color' => 'yellow'],
        ['label' => 'Lulus Hari Ini', 'value' => $statistics['lulus_hari_ini'], 'icon' => 'fa-award', 'color' => 'green'],
        ['label' => 'Tidak Lulus', 'value' => $statistics['tidak_lulus_hari_ini'], 'icon' => 'fa-ban', 'color' => 'red'],
        ];
        $colorMap = [
        'blue' => ['bg' => 'bg-blue-50', 'icon' => 'bg-blue-100 text-blue-600'],
        'emerald' => ['bg' => 'bg-emerald-50', 'icon' => 'bg-emerald-100 text-emerald-600'],
        'purple' => ['bg' => 'bg-purple-50', 'icon' => 'bg-purple-100 text-purple-600'],
        'yellow' => ['bg' => 'bg-yellow-50', 'icon' => 'bg-yellow-100 text-yellow-600'],
        'green' => ['bg' => 'bg-green-50', 'icon' => 'bg-green-100 text-green-600'],
        'red' => ['bg' => 'bg-red-50', 'icon' => 'bg-red-100 text-red-600'],
        ];
        @endphp

        @foreach($cards as $card)
        @php $c = $colorMap[$card['color']]; @endphp
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl {{ $c['icon'] }} flex items-center justify-center">
                    <i class="fas {{ $card['icon'] }} text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-800">{{ $card['value'] }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ $card['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Pendaftaran menunggu --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-800">Pendaftaran Menunggu Review</h3>
                <p class="text-xs text-slate-400 mt-0.5">Perlu tindakan segera</p>
            </div>
            <a href="{{ route('admin.pendaftaran.index') }}"
                class="text-emerald-600 text-sm font-semibold hover:underline">
                Lihat Semua →
            </a>
        </div>
        <div class="overflow-x-auto">
            @php
            $menungguList = \App\Models\Pendaftaran::with('kendaraan')
            ->where('status', 'menunggu')
            ->latest()
            ->limit(5)
            ->get();
            @endphp
            @if($menungguList->isEmpty())
            <div class="text-center py-10">
                <i class="fas fa-check-circle text-3xl text-emerald-300 mb-2"></i>
                <p class="text-slate-400 text-sm">Tidak ada pendaftaran yang menunggu</p>
            </div>
            @else
            <table class="w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">No. Plat</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Pemilik</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Jenis</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tanggal Daftar</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($menungguList as $p)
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
                            {{ $p->tanggal_daftar ? $p->tanggal_daftar->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.pendaftaran.show', $p->id) }}"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                Review
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

    {{-- Riwayat uji terbaru --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h3 class="font-bold text-slate-800">Riwayat Uji Terbaru</h3>
            <p class="text-xs text-slate-400 mt-0.5">10 hasil uji terakhir</p>
        </div>
        <div class="overflow-x-auto">
            @if($recent_ujian->isEmpty())
            <div class="text-center py-10">
                <p class="text-slate-400 text-sm">Belum ada data hasil uji</p>
            </div>
            @else
            <table class="w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">No. Plat</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Operator</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tanggal Uji</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Hasil</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($recent_ujian as $u)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-mono font-bold text-sm text-slate-800">
                            {{ $u->kendaraan->no_plat ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $u->operator->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            {{ $u->tanggal_uji ? \Carbon\Carbon::parse($u->tanggal_uji)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                {{ $u->hasil === 'lulus' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $u->hasil === 'lulus' ? 'Lulus' : 'Tidak Lulus' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

</div>
@endsection