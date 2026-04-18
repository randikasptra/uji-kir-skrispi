@extends('layouts.operator')

@section('page-title', 'Input Hasil Uji')
@section('page-subtitle', 'Isi hasil pengujian untuk setiap parameter')

@section('content')
<div class="max-w-3xl space-y-5">

    {{-- Info kendaraan --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Kendaraan diuji</p>
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                <i class="fas fa-car text-blue-600 text-xl"></i>
            </div>
            <div class="flex-1">
                <p class="font-bold text-slate-800 font-mono text-lg">{{ $pendaftaran->kendaraan->no_plat }}</p>
                <p class="text-sm text-slate-500">
                    {{ $pendaftaran->kendaraan->merk }} {{ $pendaftaran->kendaraan->jenis }}
                    · {{ $pendaftaran->kendaraan->tahun }}
                    · {{ $pendaftaran->kendaraan->nama_pemilik }}
                </p>
            </div>
            <span class="text-xs font-semibold px-3 py-1 rounded-full
                {{ $pendaftaran->kendaraan->vehicle_type === 'baru' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">
                {{ $pendaftaran->kendaraan->vehicle_type === 'baru' ? 'Uji Baru' : 'Perpanjangan' }}
            </span>
        </div>
    </div>

    <form action="{{ route('operator.uji.store', $pendaftaran->id) }}" method="POST">
        @csrf

        {{-- Item pengujian --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-5">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-3">
                <h2 class="text-white font-bold">Parameter Pengujian</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($masterPengujians as $master)
                <div class="p-5">
                    <div class="flex items-start justify-between gap-4 mb-3">
                        <div>
                            <p class="font-semibold text-slate-800">{{ $master->nama_pengujian }}</p>
                            @if($master->batas_minimum)
                            <p class="text-xs text-slate-400 mt-0.5">
                                Batas minimum: {{ $master->batas_minimum }} {{ $master->satuan }}
                            </p>
                            @endif
                            @if($master->keterangan)
                            <p class="text-xs text-slate-400">{{ $master->keterangan }}</p>
                            @endif
                        </div>

                        {{-- Status lulus/tidak --}}
                        <div class="flex gap-2 flex-shrink-0">
                            <label class="flex items-center gap-1.5 cursor-pointer">
                                <input type="radio"
                                       name="hasil_pengujian[{{ $master->id }}][status]"
                                       value="lulus"
                                       class="text-green-600"
                                       required>
                                <span class="text-xs font-semibold text-green-700 bg-green-100 px-2 py-1 rounded-lg">Lulus</span>
                            </label>
                            <label class="flex items-center gap-1.5 cursor-pointer">
                                <input type="radio"
                                       name="hasil_pengujian[{{ $master->id }}][status]"
                                       value="tidak_lulus"
                                       class="text-red-600">
                                <span class="text-xs font-semibold text-red-700 bg-red-100 px-2 py-1 rounded-lg">Tidak Lulus</span>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">
                                Nilai {{ $master->satuan ? '(' . $master->satuan . ')' : '' }}
                            </label>
                            <input type="number" step="0.01"
                                   name="hasil_pengujian[{{ $master->id }}][nilai]"
                                   class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
                                   placeholder="Masukkan nilai...">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Keterangan</label>
                            <input type="text"
                                   name="hasil_pengujian[{{ $master->id }}][keterangan]"
                                   class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
                                   placeholder="Catatan...">
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-10 text-center text-slate-400">
                    <i class="fas fa-exclamation-circle text-2xl mb-2"></i>
                    <p class="text-sm">Belum ada parameter pengujian.</p>
                    <p class="text-xs mt-1">Minta admin untuk menambahkan master pengujian terlebih dahulu.</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Hasil akhir --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-4">
            <h3 class="font-bold text-slate-800">Hasil Akhir Keseluruhan</h3>

            <div class="grid grid-cols-2 gap-4">
                <label class="cursor-pointer">
                    <input type="radio" name="hasil" value="lulus" class="sr-only peer" required>
                    <div class="p-4 border-2 border-slate-200 rounded-xl peer-checked:border-green-400 peer-checked:bg-green-50 transition text-center">
                        <i class="fas fa-award text-2xl text-green-400 mb-2"></i>
                        <p class="font-bold text-slate-800">Lulus</p>
                        <p class="text-xs text-slate-500 mt-0.5">Kendaraan layak jalan</p>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="hasil" value="tidak_lulus" class="sr-only peer">
                    <div class="p-4 border-2 border-slate-200 rounded-xl peer-checked:border-red-400 peer-checked:bg-red-50 transition text-center">
                        <i class="fas fa-ban text-2xl text-red-400 mb-2"></i>
                        <p class="font-bold text-slate-800">Tidak Lulus</p>
                        <p class="text-xs text-slate-500 mt-0.5">Perlu perbaikan</p>
                    </div>
                </label>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Catatan Operator</label>
                <textarea name="catatan" rows="3"
                          class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
                          placeholder="Catatan tambahan untuk pemilik kendaraan..."></textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('operator.antrian') }}"
                   class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition text-sm">
                    Batal
                </a>
                <button type="submit"
                        onclick="return confirm('Simpan hasil uji ini? Tidak bisa diubah setelah disimpan.')"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-xl transition text-sm">
                    <i class="fas fa-save mr-2"></i>Simpan Hasil Uji
                </button>
            </div>
        </div>

    </form>
</div>
@endsection