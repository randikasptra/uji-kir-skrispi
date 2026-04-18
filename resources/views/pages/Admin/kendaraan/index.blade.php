@extends('layouts.admin')

@section('page-title', 'Kelola Kendaraan')
@section('page-subtitle', 'Semua kendaraan terdaftar di sistem')

@section('content')
<div class="space-y-5">

    {{-- Filter --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari no. plat, pemilik, atau merk..."
                class="flex-1 min-w-48 px-4 py-2 border border-slate-200 rounded-xl text-sm focus:border-emerald-400">
            <select name="type" class="px-4 py-2 border border-slate-200 rounded-xl text-sm">
                <option value="semua">Semua Jenis</option>
                <option value="baru" {{ request('type') === 'baru' ? 'selected' : '' }}>Uji Baru</option>
                <option value="lama" {{ request('type') === 'lama' ? 'selected' : '' }}>Perpanjangan</option>
            </select>
            <button type="submit"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-xl text-sm font-semibold transition">
                <i class="fas fa-search mr-1"></i> Cari
            </button>
            @if(request('search') || request('type'))
            <a href="{{ route('admin.kendaraan.index') }}"
                class="px-4 py-2 border border-slate-200 rounded-xl text-sm text-slate-500 hover:bg-slate-50">Reset</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">No. Plat</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Pemilik</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Merk & Jenis</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tahun</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Jenis Uji</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($kendaraans as $k)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-mono font-bold text-sm text-slate-800">{{ $k->no_plat }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            <p>{{ $k->nama_pemilik }}</p>
                            <p class="text-xs text-slate-400">{{ $k->user->email ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $k->merk }} {{ $k->jenis }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $k->tahun }}</td>
                        <td class="px-6 py-4">
                            <span class="text-xs font-semibold px-2 py-1 rounded-full
                                {{ $k->vehicle_type === 'baru' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $k->vehicle_type === 'baru' ? 'Uji Baru' : 'Perpanjangan' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.kendaraan.show', $k->id) }}"
                                class="text-emerald-600 hover:text-emerald-700 text-xs font-semibold border border-emerald-200 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-12 text-slate-400">Tidak ada kendaraan ditemukan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $kendaraans->links() }}
            </div>
        </div>
    </div>
</div>
@endsection