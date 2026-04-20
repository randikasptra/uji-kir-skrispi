@extends('layouts.admin')

@section('page-title', 'Master Pengujian')
@section('page-subtitle', 'Kelola item dan parameter uji KIR')

@section('content')
<div class="space-y-5">

    @if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    <div class="flex justify-end">
        <a href="{{ route('admin.master-pengujian.create') }}"
            class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-5 py-2 rounded-xl transition">
            <i class="fas fa-plus mr-2"></i>Tambah Item Uji
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Nama Pengujian</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Batas Minimum</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Satuan</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Keterangan</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pengujians as $p)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-semibold text-slate-800 text-sm">{{ $p->nama_pengujian }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $p->batas_minimum ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $p->satuan ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $p->keterangan ?? '-' }}</td>
                        <td class="px-6 py-4 text-center flex items-center justify-center gap-2">
                            <a href="{{ route('admin.master-pengujian.edit', $p->id) }}"
                                class="text-emerald-600 hover:text-emerald-700 text-xs font-semibold border border-emerald-200 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.master-pengujian.destroy', $p->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('Hapus item uji ini?')"
                                    class="text-red-500 hover:text-red-600 text-xs font-semibold border border-red-200 px-3 py-1.5 rounded-lg hover:bg-red-50 transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-slate-400">
                            Belum ada item pengujian. <a href="{{ route('admin.master-pengujian.create') }}" class="text-emerald-600 hover:underline">Tambah sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $pengujians->links() }}
            </div>
        </div>
    </div>
</div>
@endsection