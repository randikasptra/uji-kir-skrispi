@extends('layouts.operator')

@section('page-title', 'Input Hasil Uji')
@section('page-subtitle', 'Pra Uji & Uji Teknis Kendaraan')

@section('content')
<div class="max-w-4xl space-y-5">

    {{-- Info Kendaraan --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-3 flex items-center justify-between">
            <h2 class="text-white font-bold">Informasi Kendaraan</h2>
            <span class="text-blue-200 text-xs font-mono">{{ $pendaftaran->kendaraan->no_plat }}</span>
        </div>
        <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Pemilik</p>
                <p class="font-semibold text-slate-700">{{ $pendaftaran->kendaraan->nama_pemilik }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Merk / Jenis</p>
                <p class="font-semibold text-slate-700">{{ $pendaftaran->kendaraan->merk }} {{ $pendaftaran->kendaraan->jenis }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Tahun</p>
                <p class="font-semibold text-slate-700">{{ $pendaftaran->kendaraan->tahun }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Jenis Uji</p>
                <span class="text-xs font-semibold px-2 py-1 rounded-full
                    {{ $pendaftaran->kendaraan->vehicle_type === 'baru' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">
                    {{ $pendaftaran->kendaraan->vehicle_type === 'baru' ? 'Uji Baru' : 'Perpanjangan' }}
                </span>
            </div>
        </div>
    </div>

    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('operator.uji.store', $pendaftaran->id) }}" method="POST">
        @csrf

        @foreach($masterPengujians as $namaUji => $items)
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-4">
            <div class="px-6 py-3 border-b border-slate-100 bg-slate-50">
                <h3 class="font-bold text-slate-700">{{ $namaUji }}</h3>
            </div>
            <div class="divide-y divide-slate-50">
                @foreach($items as $master)
                @php
                $existing = $hasilExisting[$master->id] ?? null;
                @endphp
                <div class="p-5">
                    <div class="flex flex-wrap items-start justify-between gap-4">

                        {{-- Info parameter --}}
                        <div class="flex-1 min-w-48">
                            <p class="font-semibold text-slate-800 text-sm">
                                {{ $master->parameter_detail ?? $master->nama_pengujian }}
                            </p>
                            <div class="flex flex-wrap gap-2 mt-1">
                                @if($master->satuan)
                                <span class="text-xs text-slate-500">Satuan: <b>{{ $master->satuan }}</b></span>
                                @endif
                                @if($master->batas_minimum !== null || $master->batas_maksimum !== null)
                                <span class="text-xs text-slate-500">
                                    Ambang batas:
                                    @if($master->batas_minimum !== null && $master->batas_maksimum !== null)
                                    <b>{{ $master->batas_minimum }} – {{ $master->batas_maksimum }} {{ $master->satuan }}</b>
                                    @elseif($master->batas_minimum !== null)
                                    <b>min {{ $master->batas_minimum }} {{ $master->satuan }}</b>
                                    @else
                                    <b>maks {{ $master->batas_maksimum }} {{ $master->satuan }}</b>
                                    @endif
                                </span>
                                @endif
                                @if($master->kategori_kendaraan)
                                <span class="text-xs bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full">{{ $master->kategori_kendaraan }}</span>
                                @endif
                                @if($master->bahan_bakar)
                                <span class="text-xs bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full">{{ $master->bahan_bakar }}</span>
                                @endif
                            </div>
                        </div>

                        {{-- Input nilai & status --}}
                        <div class="flex flex-wrap items-center gap-3">
                            {{-- Nilai --}}
                            <div>
                                <label class="block text-xs text-slate-500 mb-1">Nilai</label>
                                <input type="number" step="0.01"
                                    name="hasil[{{ $master->id }}][nilai]"
                                    value="{{ old("hasil.{$master->id}.nilai", $existing?->nilai) }}"
                                    class="w-28 px-3 py-1.5 border border-slate-200 rounded-lg text-sm focus:border-blue-400"
                                    placeholder="–">
                            </div>

                            {{-- Keterangan --}}
                            <div>
                                <label class="block text-xs text-slate-500 mb-1">Keterangan</label>
                                <input type="text"
                                    name="hasil[{{ $master->id }}][keterangan]"
                                    value="{{ old("hasil.{$master->id}.keterangan", $existing?->keterangan) }}"
                                    class="w-40 px-3 py-1.5 border border-slate-200 rounded-lg text-sm focus:border-blue-400"
                                    placeholder="opsional">
                            </div>

                            {{-- Status toggle --}}
                            <div>
                                <label class="block text-xs text-slate-500 mb-1">Status <span class="text-red-500">*</span></label>
                                <div class="flex rounded-lg overflow-hidden border border-slate-200">
                                    <label class="flex-1 cursor-pointer">
                                        <input type="radio"
                                            name="hasil[{{ $master->id }}][status]"
                                            value="lulus"
                                            class="sr-only peer"
                                            {{ old("hasil.{$master->id}.status", $existing?->status) === 'lulus' ? 'checked' : '' }}
                                            required>
                                        <span class="block px-3 py-1.5 text-xs font-semibold text-center
                                            text-slate-500 peer-checked:bg-emerald-500 peer-checked:text-white transition">
                                            ✓ Lulus
                                        </span>
                                    </label>
                                    <label class="flex-1 cursor-pointer border-l border-slate-200">
                                        <input type="radio"
                                            name="hasil[{{ $master->id }}][status]"
                                            value="tidak_lulus"
                                            class="sr-only peer"
                                            {{ old("hasil.{$master->id}.status", $existing?->status) === 'tidak_lulus' ? 'checked' : '' }}>
                                        <span class="block px-3 py-1.5 text-xs font-semibold text-center
                                            text-slate-500 peer-checked:bg-red-500 peer-checked:text-white transition">
                                            ✗ Tidak
                                        </span>
                                    </label>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        {{-- Catatan & Submit --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Catatan Akhir <span class="text-slate-400 font-normal">(opsional)</span></label>
                <textarea name="catatan_akhir" rows="3"
                    class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:border-blue-400"
                    placeholder="Catatan tambahan untuk hasil uji ini...">{{ old('catatan_akhir') }}</textarea>
            </div>

            {{-- Preview hasil akhir otomatis --}}
            <div id="preview-hasil" class="hidden p-4 rounded-xl text-sm font-semibold text-center"></div>

            <button type="submit"
                onclick="return confirm('Simpan hasil uji ini? Keputusan akan dicatat sebagai hasil akhir.')"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-2xl transition">
                <i class="fas fa-save mr-2"></i>Simpan Hasil Uji
            </button>
        </div>

    </form>
</div>

<script>
    // Preview hasil akhir real-time berdasarkan radio yang dipilih
    function updatePreview() {
        const radios = document.querySelectorAll('input[type="radio"][value="tidak_lulus"]:checked');
        const preview = document.getElementById('preview-hasil');

        if (document.querySelectorAll('input[type="radio"]:checked').length === 0) {
            preview.classList.add('hidden');
            return;
        }

        preview.classList.remove('hidden');
        if (radios.length > 0) {
            preview.className = 'p-4 rounded-xl text-sm font-semibold text-center bg-red-50 text-red-700 border border-red-200';
            preview.innerHTML = `<i class="fas fa-times-circle mr-2"></i>Hasil Akhir: TIDAK LULUS (${radios.length} item gagal)`;
        } else {
            preview.className = 'p-4 rounded-xl text-sm font-semibold text-center bg-emerald-50 text-emerald-700 border border-emerald-200';
            preview.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Hasil Akhir: LULUS';
        }
    }

    document.querySelectorAll('input[type="radio"]').forEach(r => {
        r.addEventListener('change', updatePreview);
    });
</script>
@endsection