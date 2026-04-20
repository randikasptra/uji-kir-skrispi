@extends('layouts.admin')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan sistem uji KIR')

@section('content')
<div class="space-y-6">

    {{-- ── Kartu Statistik ── --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

        @php
        $cards = [
            ['label'=>'Total Pendaftaran', 'value'=>$stats['total'],       'icon'=>'fa-clipboard-list', 'bg'=>'bg-slate-100',   'text'=>'text-slate-600',   'val'=>'text-slate-800'],
            ['label'=>'Menunggu Review',   'value'=>$stats['menunggu'],    'icon'=>'fa-clock',          'bg'=>'bg-yellow-100',  'text'=>'text-yellow-600',  'val'=>'text-yellow-700'],
            ['label'=>'Disetujui',         'value'=>$stats['disetujui'],   'icon'=>'fa-check-circle',   'bg'=>'bg-emerald-100', 'text'=>'text-emerald-600', 'val'=>'text-emerald-700'],
            ['label'=>'Sedang Diuji',      'value'=>$stats['proses'],      'icon'=>'fa-cogs',           'bg'=>'bg-blue-100',    'text'=>'text-blue-600',    'val'=>'text-blue-700'],
            ['label'=>'Lulus',             'value'=>$stats['lulus'],       'icon'=>'fa-trophy',         'bg'=>'bg-green-100',   'text'=>'text-green-600',   'val'=>'text-green-700'],
            ['label'=>'Tidak Lulus',       'value'=>$stats['tidak_lulus'], 'icon'=>'fa-times-circle',   'bg'=>'bg-orange-100',  'text'=>'text-orange-600',  'val'=>'text-orange-700'],
            ['label'=>'Ditolak',           'value'=>$stats['ditolak'],     'icon'=>'fa-ban',            'bg'=>'bg-red-100',     'text'=>'text-red-500',     'val'=>'text-red-700'],
        ];
        @endphp

        @foreach($cards as $card)
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl {{ $card['bg'] }} flex items-center justify-center flex-shrink-0">
                <i class="fas {{ $card['icon'] }} {{ $card['text'] }}"></i>
            </div>
            <div>
                <p class="text-xs text-slate-400 font-medium">{{ $card['label'] }}</p>
                <p class="text-2xl font-bold {{ $card['val'] }}">{{ $card['value'] }}</p>
            </div>
        </div>
        @endforeach

    </div>

    {{-- ── Grafik & Terbaru ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Grafik --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-slate-800">Pendaftaran per Bulan</h3>
                    <p class="text-xs text-slate-400">12 bulan terakhir</p>
                </div>
            </div>
            <canvas id="grafikBulanan" height="110"></canvas>
        </div>

        {{-- Ringkasan status --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <h3 class="font-bold text-slate-800 mb-4">Distribusi Status</h3>
            <canvas id="grafikDonut" height="200"></canvas>
            <div class="mt-4 space-y-2">
                @foreach([
                    ['label'=>'Lulus',       'val'=>$stats['lulus'],       'color'=>'bg-green-500'],
                    ['label'=>'Tidak Lulus', 'val'=>$stats['tidak_lulus'], 'color'=>'bg-orange-400'],
                    ['label'=>'Ditolak',     'val'=>$stats['ditolak'],     'color'=>'bg-red-400'],
                    ['label'=>'Proses',      'val'=>$stats['proses'],      'color'=>'bg-blue-400'],
                    ['label'=>'Menunggu',    'val'=>$stats['menunggu'],    'color'=>'bg-yellow-400'],
                ] as $item)
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full {{ $item['color'] }}"></span>
                        <span class="text-slate-600">{{ $item['label'] }}</span>
                    </div>
                    <span class="font-bold text-slate-800">{{ $item['val'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

    </div>

    {{-- ── Pendaftaran Terbaru ── --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-800">Pendaftaran Terbaru</h3>
            <a href="{{ route('admin.pendaftaran.index') }}"
               class="text-xs text-emerald-600 hover:underline font-semibold">Lihat semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">No. Plat</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Pemilik</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Jalur</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($terbaru as $p)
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
                        <td class="px-6 py-3 font-mono font-bold text-sm text-slate-800">
                            {{ $p->kendaraan->no_plat ?? '-' }}
                        </td>
                        <td class="px-6 py-3 text-sm text-slate-600">
                            {{ $p->kendaraan->nama_pemilik ?? '-' }}
                        </td>
                        <td class="px-6 py-3 text-sm text-slate-500">
                            <i class="fas {{ $p->jalur === 'online' ? 'fa-wifi' : 'fa-walking' }} mr-1 text-emerald-500"></i>
                            {{ ucfirst($p->jalur) }}
                        </td>
                        <td class="px-6 py-3 text-sm text-slate-500">
                            {{ $p->tanggal_daftar ? $p->tanggal_daftar->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-6 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-bold {{ $s['bg'] }} {{ $s['text'] }}">
                                {{ $s['label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <a href="{{ route('admin.pendaftaran.show', $p->id) }}"
                               class="text-xs text-emerald-600 hover:underline font-semibold">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-slate-400 text-sm">Belum ada pendaftaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = @json($grafikLabel);
const data   = @json($grafikData);

// ── Line chart bulanan ──────────────────────────────────────────────
new Chart(document.getElementById('grafikBulanan'), {
    type: 'line',
    data: {
        labels,
        datasets: [{
            label: 'Pendaftaran',
            data,
            borderColor: '#059669',
            backgroundColor: 'rgba(5,150,105,0.08)',
            borderWidth: 2.5,
            pointBackgroundColor: '#059669',
            pointRadius: 4,
            fill: true,
            tension: 0.4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1, precision: 0 },
                grid: { color: '#f1f5f9' }
            },
            x: { grid: { display: false } }
        }
    }
});

// ── Donut chart distribusi ──────────────────────────────────────────
new Chart(document.getElementById('grafikDonut'), {
    type: 'doughnut',
    data: {
        labels: ['Lulus', 'Tidak Lulus', 'Ditolak', 'Proses', 'Menunggu'],
        datasets: [{
            data: [
                {{ $stats['lulus'] }},
                {{ $stats['tidak_lulus'] }},
                {{ $stats['ditolak'] }},
                {{ $stats['proses'] }},
                {{ $stats['menunggu'] }},
            ],
            backgroundColor: ['#22c55e','#fb923c','#f87171','#60a5fa','#fbbf24'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        cutout: '70%',
        plugins: { legend: { display: false } }
    }
});
</script>
@endsection