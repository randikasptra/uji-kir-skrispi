@extends('layouts.operator')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard Operator</h1>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-blue-100 rounded-lg p-4">
            <div class="text-blue-600 text-sm">Antrian Hari Ini</div>
            <div class="text-2xl font-bold">{{ $statistics['antrian_hari_ini'] }}</div>
        </div>
        <div class="bg-green-100 rounded-lg p-4">
            <div class="text-green-600 text-sm">Total Uji Hari Ini</div>
            <div class="text-2xl font-bold">{{ $statistics['total_uji_hari_ini'] }}</div>
        </div>
        <div class="bg-emerald-100 rounded-lg p-4">
            <div class="text-emerald-600 text-sm">Lulus</div>
            <div class="text-2xl font-bold">{{ $statistics['lulus_hari_ini'] }}</div>
        </div>
        <div class="bg-red-100 rounded-lg p-4">
            <div class="text-red-600 text-sm">Tidak Lulus</div>
            <div class="text-2xl font-bold">{{ $statistics['tidak_lulus_hari_ini'] }}</div>
        </div>
    </div>

    <!-- Antrian Terbaru -->
    <h2 class="text-xl font-bold text-gray-800 mb-4">Antrian Terbaru</h2>
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Plat</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pemilik</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jadwal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($antrian_terbaru as $antrian)
                <tr>
                    <td class="px-6 py-4">{{ $antrian->kendaraan->no_plat }}</td>
                    <td class="px-6 py-4">{{ $antrian->kendaraan->nama_pemilik }}</td>
                    <td class="px-6 py-4">{{ $antrian->jadwal_uji }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">Menunggu</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection