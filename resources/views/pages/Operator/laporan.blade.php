@extends('layouts.operator')

@section('page-title', 'Riwayat Uji')
@section('page-subtitle', 'Semua hasil uji yang sudah dikerjakan')

@section('content')
<div class="space-y-5">

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            @if($riwayat->isEmpty())
            <div class="text-center py-16">
                <i class="fas fa-clipboard text-4xl text-slate-300 mb-3"></i>
                <p class="text-slate-500">Belum ada riwayat uji</p>
            </div>
            @else
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">No. Plat</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Pemilik</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tanggal Uji</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Hasil</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($riwayat as $r)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-mono font-bold text-sm text-slate-800">
                            {{ $r->kendaraan->no_plat ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $r->kendaraan->nama_pemilik ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            {{ $r->tanggal_uji ? \Carbon\Carbon::parse($r->tanggal_uji)->format('d/m/Y H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                {{ $r->hasil === 'lulus' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $r->hasil === 'lulus' ? 'Lulus' : 'Tidak Lulus' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('operator.uji.show', $r->id) }}"
                                class="text-blue-600 hover:text-blue-700 text-xs font-semibold border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-50 transition">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $riwayat->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection