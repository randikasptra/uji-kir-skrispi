@extends('layouts.app')

@section('content')
<div class="space-y-6">
    
    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl shadow-sm animate-fade-in">
            <div class="flex items-center gap-3">
                <i class="fas fa-check-circle text-emerald-500"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl shadow-sm">
            <div class="flex items-center gap-3">
                <i class="fas fa-exclamation-circle text-red-500"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    {{-- WELCOME CARD --}}
    <div class="bg-gradient-to-r from-emerald-600 to-emerald-800 rounded-2xl shadow-xl overflow-hidden">
        <div class="px-8 py-8 text-white">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight">
                        Halo, {{ Auth::user()->name }}! 👋
                    </h1>
                    <p class="text-emerald-100 mt-2">
                        Selamat datang di Sistem Uji KIR Digital Kota Tasikmalaya
                    </p>
                    <div class="mt-4 flex gap-3">
                        <span class="bg-white/20 backdrop-blur px-3 py-1 rounded-full text-xs font-semibold">
                            <i class="fas fa-user-shield mr-1"></i> Pemilik Kendaraan
                        </span>
                        <span class="bg-white/20 backdrop-blur px-3 py-1 rounded-full text-xs font-semibold">
                            <i class="fas fa-calendar-alt mr-1"></i> {{ now()->format('d F Y') }}
                        </span>
                    </div>
                </div>
                <div class="hidden md:block">
                    <i class="fas fa-clipboard-list text-7xl text-white/20"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- STATISTIK CARD --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Kendaraan -->
        <div class="bg-white rounded-2xl shadow-md border border-slate-100 p-6 hover:shadow-lg transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-semibold uppercase tracking-wider">Total Kendaraan</p>
                    <h2 class="text-4xl font-extrabold text-slate-800 mt-2">{{ $statistics['total_kendaraan'] }}</h2>
                    <p class="text-xs text-slate-400 mt-1">Unit terdaftar</p>
                </div>
                <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center group-hover:bg-emerald-600 transition-colors">
                    <i class="fas fa-car-side text-2xl text-emerald-600 group-hover:text-white transition-colors"></i>
                </div>
            </div>
        </div>

        <!-- Pendaftaran Aktif -->
        <div class="bg-white rounded-2xl shadow-md border border-slate-100 p-6 hover:shadow-lg transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-semibold uppercase tracking-wider">Pendaftaran Aktif</p>
                    <h2 class="text-4xl font-extrabold text-slate-800 mt-2">{{ $statistics['pendaftaran_aktif'] }}</h2>
                    <p class="text-xs text-slate-400 mt-1">Menunggu verifikasi</p>
                </div>
                <div class="w-14 h-14 bg-yellow-100 rounded-2xl flex items-center justify-center group-hover:bg-yellow-600 transition-colors">
                    <i class="fas fa-clock text-2xl text-yellow-600 group-hover:text-white transition-colors"></i>
                </div>
            </div>
        </div>

        <!-- Riwayat Uji -->
        <div class="bg-white rounded-2xl shadow-md border border-slate-100 p-6 hover:shadow-lg transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-semibold uppercase tracking-wider">Riwayat Uji</p>
                    <h2 class="text-4xl font-extrabold text-slate-800 mt-2">{{ $statistics['riwayat_ujian'] }}</h2>
                    <p class="text-xs text-slate-400 mt-1">Total pemeriksaan</p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center group-hover:bg-blue-600 transition-colors">
                    <i class="fas fa-history text-2xl text-blue-600 group-hover:text-white transition-colors"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ACTION MENU --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Kelola Kendaraan -->
        <div class="bg-white rounded-2xl shadow-md border border-slate-100 p-6 hover:shadow-xl transition-all group cursor-pointer" onclick="window.location='{{ route('user.kendaraan.index') }}'">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center group-hover:bg-emerald-600 transition-colors">
                    <i class="fas fa-truck text-xl text-emerald-600 group-hover:text-white transition-colors"></i>
                </div>
                <div class="flex-1">
                    <h3 class="font-bold text-lg text-slate-800">Kelola Kendaraan</h3>
                    <p class="text-sm text-slate-500 mt-1">Tambah, edit, atau hapus data kendaraan Anda</p>
                    <div class="mt-3 text-emerald-600 font-semibold text-sm group-hover:translate-x-1 transition-transform inline-flex items-center gap-1">
                        Kelola <i class="fas fa-arrow-right text-xs"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Uji KIR -->
        <div class="bg-white rounded-2xl shadow-md border border-slate-100 p-6 hover:shadow-xl transition-all group cursor-pointer" onclick="window.location='{{ route('user.pendaftaran.create') }}'">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center group-hover:bg-green-600 transition-colors">
                    <i class="fas fa-clipboard-list text-xl text-green-600 group-hover:text-white transition-colors"></i>
                </div>
                <div class="flex-1">
                    <h3 class="font-bold text-lg text-slate-800">Daftar Uji KIR</h3>
                    <p class="text-sm text-slate-500 mt-1">Pilih kendaraan dan daftar uji kelayakan</p>
                    <div class="mt-3 text-green-600 font-semibold text-sm group-hover:translate-x-1 transition-transform inline-flex items-center gap-1">
                        Daftar Sekarang <i class="fas fa-arrow-right text-xs"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Pendaftaran -->
        <div class="bg-white rounded-2xl shadow-md border border-slate-100 p-6 hover:shadow-xl transition-all group cursor-pointer" onclick="window.location='{{ route('user.pendaftaran.index') }}'">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center group-hover:bg-yellow-600 transition-colors">
                    <i class="fas fa-chart-line text-xl text-yellow-600 group-hover:text-white transition-colors"></i>
                </div>
                <div class="flex-1">
                    <h3 class="font-bold text-lg text-slate-800">Status Pendaftaran</h3>
                    <p class="text-sm text-slate-500 mt-1">Lacak status uji kendaraan Anda</p>
                    <div class="mt-3 text-yellow-600 font-semibold text-sm group-hover:translate-x-1 transition-transform inline-flex items-center gap-1">
                        Lihat Status <i class="fas fa-arrow-right text-xs"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- RIWAYAT TERBARU --}}
    <div class="bg-white rounded-2xl shadow-md border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-lg text-slate-800">
                    <i class="fas fa-history text-emerald-500 mr-2"></i>Riwayat Terbaru
                </h3>
                <p class="text-sm text-slate-500 mt-1">5 riwayat uji terakhir Anda</p>
            </div>
            @if($riwayat_terbaru->count() > 0)
                <a href="{{ route('user.pendaftaran.index') }}" class="text-emerald-600 text-sm font-semibold hover:underline">
                    Lihat Semua →
                </a>
            @endif
        </div>

        <div class="overflow-x-auto">
            @if($riwayat_terbaru->count() > 0)
                <table class="w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">No. Plat</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Merk</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Tanggal Uji</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($riwayat_terbaru as $item)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 font-mono text-sm font-semibold text-slate-700">
                                    {{ $item->kendaraan->no_plat ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $item->kendaraan->merk ?? '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusClass = match($item->status) {
                                            'lulus' => 'bg-green-100 text-green-700',
                                            'tidak_lulus' => 'bg-red-100 text-red-700',
                                            'proses' => 'bg-blue-100 text-blue-700',
                                            'menunggu' => 'bg-yellow-100 text-yellow-700',
                                            'disetujui' => 'bg-emerald-100 text-emerald-700',
                                            'ditolak' => 'bg-red-100 text-red-700',
                                            default => 'bg-gray-100 text-gray-700',
                                        };
                                    @endphp
                                    <span class="px-3 py-1 text-xs font-bold rounded-full {{ $statusClass }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500">
                                    {{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('user.pendaftaran.show', $item->id) }}" 
                                       class="text-emerald-600 hover:text-emerald-700 text-sm font-semibold">
                                        Detail <i class="fas fa-chevron-right text-xs"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-inbox text-5xl text-slate-300 mb-4"></i>
                    <p class="text-slate-500">Belum ada riwayat uji</p>
                    <a href="{{ route('user.pendaftaran.create') }}" 
                       class="inline-block mt-3 text-emerald-600 font-semibold hover:underline">
                        Daftar uji sekarang →
                    </a>
                </div>
            @endif
        </div>
    </div>

</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.5s ease-out;
    }
</style>
@endsection