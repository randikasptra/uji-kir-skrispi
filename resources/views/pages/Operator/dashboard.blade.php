{{-- resources/views/pages/operator/dashboard.blade.php --}}
@extends('layouts.operator')

@section('page-title', 'Dashboard Operator')
@section('page-subtitle', 'Ringkasan aktivitas uji hari ini')

@section('content')
<div class="space-y-6">

    {{-- Statistik --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @php
        $cards = [
            ['label'=>'Antrian', 'value'=>$statistics['antrian'], 'icon'=>'fa-list-ol', 'color'=>'yellow'],
            ['label'=>'Sedang Proses', 'value'=>$statistics['proses'], 'icon'=>'fa-spinner', 'color'=>'blue'],
            ['label'=>'Lulus Hari Ini', 'value'=>$statistics['lulus_hari_ini'], 'icon'=>'fa-award', 'color'=>'green'],
            ['label'=>'Tidak Lulus', 'value'=>$statistics['tidak_lulus_hari_ini'], 'icon'=>'fa-ban', 'color'=>'red'],
        ];
        $colorMap = [
            'yellow' => 'bg-yellow-100 text-yellow-600',
            'blue' => 'bg-blue-100 text-blue-600',
            'green' => 'bg-green-100 text-green-600',
            'red' => 'bg-red-100 text-red-600',
        ];
        @endphp
        @foreach($cards as $card)
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <div class="w-10 h-10 rounded-xl {{ $colorMap[$card['color']] }} flex items-center justify-center mb-3">
                <i class="fas {{ $card['icon'] }} text-sm"></i>
            </div>
            <p class="text-2xl font-extrabold text-slate-800">{{ $card['value'] }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ $card['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Antrian terbaru --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-800">Antrian Menunggu</h3>
                <p class="text-xs text-slate-400 mt-0.5">Kendaraan siap diuji</p>
            </div>
            <a href="{{ route('operator.antrian') }}"
                class="text-blue-600 text-sm font-semibold hover:underline">
                Lihat Semua →
            </a>
        </div>
        @if($antrian_terbaru->isEmpty())
        <div class="text-center py-10">
            <i class="fas fa-check-circle text-3xl text-green-300 mb-2"></i>
            <p class="text-slate-400 text-sm">Tidak ada antrian saat ini</p>
        </div>
        @else
        <div class="divide-y divide-slate-100">
            @foreach($antrian_terbaru as $p)
            <div class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-car text-blue-600"></i>
                    </div>
                    <div>
                        <p class="font-bold text-slate-800 font-mono text-sm">{{ $p->kendaraan->no_plat ?? '-' }}</p>
                        <p class="text-xs text-slate-500">{{ $p->kendaraan->merk ?? '-' }} · {{ $p->kendaraan->vehicle_type === 'baru' ? 'Uji Baru' : 'Perpanjangan' }}</p>
                    </div>
                </div>
                <a href="{{ route('operator.uji.create', $p->id) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                    Mulai Uji
                </a>
            </div>
            @endforeach
        </div>
        @endif
    </div>

</div>
@endsection