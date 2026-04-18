@extends('layouts.operator')

@section('page-title', 'Antrian Uji KIR')
@section('page-subtitle', 'Kendaraan yang sudah disetujui admin')

@section('content')
<div class="space-y-5">

    @if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            @if($antrians->isEmpty())
            <div class="text-center py-16">
                <i class="fas fa-check-circle text-4xl text-green-300 mb-3"></i>
                <p class="text-slate-500 font-medium">Tidak ada antrian saat ini</p>
                <p class="text-slate-400 text-sm mt-1">Semua kendaraan sudah diproses</p>
            </div>
            @else
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">No. Plat</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Pemilik</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Merk & Jenis</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Jenis Uji</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tgl Daftar</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($antrians as $p)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-mono font-bold text-sm text-slate-800">
                            {{ $p->kendaraan->no_plat ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $p->kendaraan->nama_pemilik ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $p->kendaraan->merk ?? '-' }} {{ $p->kendaraan->jenis ?? '' }}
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
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('operator.uji.create', $p->id) }}"
                                class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                                <i class="fas fa-play mr-1"></i> Mulai Uji
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $antrians->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection