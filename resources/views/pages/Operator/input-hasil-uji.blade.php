{{-- resources/views/pages/operator/input-hasil-uji.blade.php --}}
<x-operator-layout>
    <div class="max-w-3xl mx-auto py-8 px-4">

        {{-- Info Kendaraan --}}
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl px-5 py-4 mb-6">
            <p class="text-sm text-emerald-700 font-medium mb-1">Kendaraan yang diuji</p>
            <p class="text-xl font-semibold text-emerald-900 tracking-widest">
                {{ $pendaftaran->kendaraan->no_plat }}
            </p>
            <p class="text-sm text-emerald-700 mt-1">
                {{ $pendaftaran->kendaraan->merk }} {{ $pendaftaran->kendaraan->jenis }}
                · {{ $pendaftaran->kendaraan->tahun }}
                · a/n {{ $pendaftaran->kendaraan->nama_pemilik }}
            </p>
        </div>

        <form method="POST" action="{{ route('operator.hasil-uji.store', $pendaftaran->id) }}">
            @csrf

            <h2 class="text-base font-semibold text-gray-800 mb-4">Input Hasil Pengujian</h2>

            <div class="space-y-3">
                @foreach($masterPengujians as $item)
                <div class="bg-white border border-gray-200 rounded-xl px-5 py-4">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $item->nama_pengujian }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $item->keterangan }}</p>
                        </div>
                        @if($item->batas_minimum !== null)
                        <span class="text-xs bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-1 rounded-full whitespace-nowrap ml-3">
                            Min: {{ $item->batas_minimum }} {{ $item->satuan }}
                        </span>
                        @endif
                    </div>
                    <div class="flex gap-3">
                        <div class="flex-1">
                            <label class="text-xs text-gray-500 mb-1 block">Nilai ({{ $item->satuan }})</label>
                            <input type="number" step="0.01"
                                name="hasil[{{ $item->id }}][nilai]"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-emerald-400 focus:outline-none"
                                placeholder="Masukkan nilai..." required />
                        </div>
                        <div class="flex-1">
                            <label class="text-xs text-gray-500 mb-1 block">Keterangan</label>
                            <input type="text"
                                name="hasil[{{ $item->id }}][keterangan]"
                                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-emerald-400 focus:outline-none"
                                placeholder="Opsional..." />
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Catatan akhir --}}
            <div class="mt-4 bg-white border border-gray-200 rounded-xl px-5 py-4">
                <label class="text-sm font-medium text-gray-800 block mb-2">Catatan Akhir (Opsional)</label>
                <textarea name="catatan_akhir" rows="3"
                    class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-emerald-400 focus:outline-none"
                    placeholder="Catatan tambahan dari operator..."></textarea>
            </div>

            <button type="submit"
                class="w-full mt-5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-3 rounded-xl text-sm transition">
                Simpan & Tentukan Hasil Akhir
            </button>
        </form>
    </div>
</x-operator-layout>