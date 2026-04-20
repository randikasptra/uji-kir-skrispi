@extends('layouts.operator')

@section('page-title', 'Input Hasil Uji')
@section('page-subtitle', 'Pra Uji & Uji Teknis Kendaraan')

@section('content')
<div class="max-w-4xl space-y-5">

    {{-- Info Kendaraan --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-3 flex items-center justify-between">
            <h2 class="text-white font-bold">Informasi Kendaraan</h2>
            <span class="text-blue-200 text-xs font-mono font-bold">
                {{ $pendaftaran->kendaraan->no_plat }}
            </span>
        </div>
        <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Pemilik</p>
                <p class="font-semibold text-slate-700">{{ $pendaftaran->kendaraan->nama_pemilik }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Merk / Jenis</p>
                <p class="font-semibold text-slate-700">
                    {{ $pendaftaran->kendaraan->merk }} {{ $pendaftaran->kendaraan->jenis }}
                </p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Tahun</p>
                <p class="font-semibold text-slate-700">{{ $pendaftaran->kendaraan->tahun }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Bahan Bakar</p>
                <span class="text-xs font-semibold px-2 py-1 rounded-full
                    {{ $pendaftaran->kendaraan->bahan_bakar === 'diesel'
                        ? 'bg-orange-100 text-orange-700'
                        : 'bg-emerald-100 text-emerald-700' }}">
                    {{ ucfirst($pendaftaran->kendaraan->bahan_bakar ?? 'bensin') }}
                </span>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Jenis Uji</p>
                <span class="text-xs font-semibold px-2 py-1 rounded-full
                    {{ $pendaftaran->kendaraan->vehicle_type === 'baru'
                        ? 'bg-blue-100 text-blue-700'
                        : 'bg-yellow-100 text-yellow-700' }}">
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

    @if($masterPengujians->isEmpty())
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-10 text-center">
        <i class="fas fa-exclamation-triangle text-3xl text-yellow-400 mb-3"></i>
        <p class="text-slate-600 font-semibold">Belum ada data master pengujian.</p>
        <p class="text-slate-400 text-sm mt-1">Minta admin untuk mengisi data master pengujian terlebih dahulu.</p>
    </div>
    @else

    <form action="{{ route('operator.uji.store', $pendaftaran->id) }}" method="POST">
        @csrf

        {{-- Loop per kategori: Pra Uji → Uji Teknis --}}
        @foreach($masterPengujians as $kategori => $items)
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-5">

            {{-- Header kategori --}}
            <div class="px-6 py-3 flex items-center gap-3
                {{ $kategori === 'Pra Uji' ? 'bg-emerald-50 border-b border-emerald-100' : 'bg-blue-50 border-b border-blue-100' }}">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center
                    {{ $kategori === 'Pra Uji' ? 'bg-emerald-500' : 'bg-blue-600' }}">
                    <i class="fas {{ $kategori === 'Pra Uji' ? 'fa-search' : 'fa-cogs' }} text-white text-xs"></i>
                </div>
                <div>
                    <h3 class="font-bold {{ $kategori === 'Pra Uji' ? 'text-emerald-800' : 'text-blue-800' }}">
                        {{ $kategori }}
                    </h3>
                    <p class="text-xs {{ $kategori === 'Pra Uji' ? 'text-emerald-600' : 'text-blue-600' }}">
                        {{ $items->count() }} item pengujian
                    </p>
                </div>
            </div>

            {{-- Items --}}
            <div class="divide-y divide-slate-50">
                @foreach($items as $master)
                @php
                $existing = $hasilExisting[$master->id] ?? null;
                @endphp
                <div class="p-5 hover:bg-slate-50 transition">
                    <div class="flex flex-wrap items-start justify-between gap-4">

                        {{-- Info parameter --}}
                        <div class="flex-1 min-w-48">
                            <p class="font-semibold text-slate-800 text-sm">
                                {{ $master->nama_pengujian }}
                                @if($master->parameter_detail)
                                <span class="text-slate-500 font-normal">
                                    — {{ $master->parameter_detail }}
                                </span>
                                @endif
                            </p>

                            <div class="flex flex-wrap gap-2 mt-1.5">
                                {{-- Satuan & ambang batas --}}
                                @if($master->batas_minimum !== null || $master->batas_maksimum !== null)
                                <span class="text-xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full">
                                    @if($master->batas_minimum !== null && $master->batas_maksimum !== null)
                                    {{ $master->batas_minimum }} – {{ $master->batas_maksimum }} {{ $master->satuan }}
                                    @elseif($master->batas_minimum !== null)
                                    min {{ $master->batas_minimum }} {{ $master->satuan }}
                                    @else
                                    maks {{ $master->batas_maksimum }} {{ $master->satuan }}
                                    @endif
                                </span>
                                @endif

                                {{-- Filter tahun --}}
                                @if($master->tahun_dari || $master->tahun_sampai)
                                <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full">
                                    @if($master->tahun_dari && $master->tahun_sampai)
                                    {{ $master->tahun_dari }}–{{ $master->tahun_sampai }}
                                    @elseif($master->tahun_dari)
                                    ≥ {{ $master->tahun_dari }}
                                    @else
                                    ≤ {{ $master->tahun_sampai }}
                                    @endif
                                </span>
                                @endif

                                {{-- Bahan bakar --}}
                                @if($master->bahan_bakar)
                                <span class="text-xs px-2 py-0.5 rounded-full
                                    {{ $master->bahan_bakar === 'diesel'
                                        ? 'bg-orange-100 text-orange-700'
                                        : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ ucfirst($master->bahan_bakar) }}
                                </span>
                                @endif

                                {{-- Kategori kendaraan --}}
                                @if($master->kategori_kendaraan)
                                <span class="text-xs bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full">
                                    {{ $master->kategori_kendaraan }}
                                </span>
                                @endif
                            </div>

                            @if($master->keterangan)
                            <p class="text-xs text-slate-400 mt-1 italic">{{ $master->keterangan }}</p>
                            @endif
                        </div>

                        {{-- Input nilai, keterangan & status --}}
                        <div class="flex flex-wrap items-end gap-3">

                            {{-- Nilai --}}
                            @if($master->satuan)
                            <div>
                                <label class="block text-xs text-slate-500 mb-1">
                                    Nilai ({{ $master->satuan }})
                                </label>
                                <input type="number" step="0.01"
                                    name="hasil[{{ $master->id }}][nilai]"
                                    value="{{ old("hasil.{$master->id}.nilai", $existing?->nilai) }}"
                                    class="w-28 px-3 py-2 border border-slate-200 rounded-lg text-sm focus:border-blue-400 focus:ring-1 focus:ring-blue-100"
                                    placeholder="–">
                            </div>
                            @endif

                            {{-- Keterangan --}}
                            <div>
                                <label class="block text-xs text-slate-500 mb-1">Keterangan</label>
                                <input type="text"
                                    name="hasil[{{ $master->id }}][keterangan]"
                                    value="{{ old("hasil.{$master->id}.keterangan", $existing?->keterangan) }}"
                                    class="w-36 px-3 py-2 border border-slate-200 rounded-lg text-sm focus:border-blue-400 focus:ring-1 focus:ring-blue-100"
                                    placeholder="opsional">
                            </div>

                            {{-- Toggle lulus / tidak --}}
                            <div>
                                <label class="block text-xs text-slate-500 mb-1">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <div class="flex rounded-xl overflow-hidden border border-slate-200">
                                    <label class="cursor-pointer">
                                        <input type="radio"
                                            name="hasil[{{ $master->id }}][status]"
                                            value="lulus"
                                            class="sr-only peer"
                                            {{ old("hasil.{$master->id}.status", $existing?->status) === 'lulus' ? 'checked' : '' }}
                                            required>
                                        <span class="block px-4 py-2 text-xs font-bold text-slate-500
                                            peer-checked:bg-emerald-500 peer-checked:text-white transition select-none">
                                            ✓ Lulus
                                        </span>
                                    </label>
                                    <label class="cursor-pointer border-l border-slate-200">
                                        <input type="radio"
                                            name="hasil[{{ $master->id }}][status]"
                                            value="tidak_lulus"
                                            class="sr-only peer"
                                            {{ old("hasil.{$master->id}.status", $existing?->status) === 'tidak_lulus' ? 'checked' : '' }}>
                                        <span class="block px-4 py-2 text-xs font-bold text-slate-500
                                            peer-checked:bg-red-500 peer-checked:text-white transition select-none">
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

            {{-- Preview hasil akhir real-time --}}
            <div id="preview-hasil"
                class="hidden p-4 rounded-xl text-sm font-semibold text-center transition-all">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Catatan Akhir
                    <span class="text-slate-400 font-normal text-xs">(opsional)</span>
                </label>
                <textarea name="catatan_akhir" rows="3"
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
                    placeholder="Catatan tambahan untuk pemilik kendaraan...">{{ old('catatan_akhir') }}</textarea>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('operator.antrian') }}"
                    class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition text-sm">
                    Batal
                </a>
                <button type="submit"
                    id="btn-submit"
                    onclick="return confirm('Simpan hasil uji ini? Keputusan tidak bisa diubah.')"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl transition text-sm">
                    <i class="fas fa-save mr-2"></i>Simpan Hasil Uji
                </button>
            </div>
        </div>

    </form>
    @endif

</div>

<script>
    // ── Preview hasil akhir real-time ────────────────────────────────────────
    function updatePreview() {
        const allRadios = document.querySelectorAll('input[type="radio"][name$="[status]"]');
        const checkedCount = document.querySelectorAll('input[type="radio"]:checked').length;
        const tidakLulus = document.querySelectorAll('input[type="radio"][value="tidak_lulus"]:checked');
        const preview = document.getElementById('preview-hasil');
        const btnSubmit = document.getElementById('btn-submit');

        // Hitung total item (tiap item ada 2 radio)
        const totalItems = allRadios.length / 2;

        if (checkedCount === 0) {
            preview.classList.add('hidden');
            return;
        }

        preview.classList.remove('hidden');

        if (tidakLulus.length > 0) {
            preview.className = 'p-4 rounded-xl text-sm font-semibold text-center bg-red-50 text-red-700 border border-red-200';
            preview.innerHTML = `<i class="fas fa-times-circle mr-2"></i>
            Prediksi: TIDAK LULUS
            <span class="text-red-500 text-xs ml-2">(${tidakLulus.length} item gagal dari ${checkedCount}/${totalItems})</span>`;
            btnSubmit.className = btnSubmit.className.replace('bg-blue-600 hover:bg-blue-700', 'bg-red-600 hover:bg-red-700');
        } else {
            preview.className = 'p-4 rounded-xl text-sm font-semibold text-center bg-emerald-50 text-emerald-700 border border-emerald-200';
            preview.innerHTML = `<i class="fas fa-check-circle mr-2"></i>
            Prediksi: LULUS
            <span class="text-emerald-500 text-xs ml-2">(${checkedCount}/${totalItems} item diisi)</span>`;
            btnSubmit.className = btnSubmit.className.replace('bg-red-600 hover:bg-red-700', 'bg-blue-600 hover:bg-blue-700');
        }
    }

    document.querySelectorAll('input[type="radio"]').forEach(r => {
        r.addEventListener('change', updatePreview);
    });
</script>
@endsection