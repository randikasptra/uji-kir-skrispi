@extends('layouts.admin')

@section('page-title', 'Pendaftaran Offline')
@section('page-subtitle', 'Input data pendaftar yang datang langsung')

@section('content')
<div class="max-w-3xl space-y-5">

    <a href="{{ route('admin.pendaftaran.index') }}"
        class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
        <i class="fas fa-arrow-left text-xs"></i> Kembali
    </a>

    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl">
        <ul class="list-disc list-inside text-sm space-y-1">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.pendaftaran.offline.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Pilih User --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-5">
            <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-3">
                <h2 class="text-white font-bold">Pilih Pemilik Akun</h2>
            </div>
            <div class="p-6">
                <label class="block text-xs font-semibold text-slate-600 mb-1">User Terdaftar <span class="text-red-500">*</span></label>
                <select id="user_id" name="user_id" required
                    class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
                    <option value="">-- Pilih User --</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} — {{ $user->email }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Data Kendaraan --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-5">
            <div class="px-6 py-3 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-800">Data Kendaraan</h3>
                <span id="autofill-badge" class="hidden text-xs bg-emerald-100 text-emerald-700 font-semibold px-2 py-1 rounded-full">
                    <i class="fas fa-magic mr-1"></i> Auto-filled
                </span>
            </div>
            <div class="p-6 space-y-4">

                {{-- Search No. Plat --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">No. Plat <span class="text-red-500">*</span></label>
                    <div class="flex gap-2">
                        <input type="text" id="no_plat" name="no_plat" value="{{ old('no_plat') }}"
                            class="flex-1 px-4 py-2 border border-slate-200 rounded-xl text-sm font-mono uppercase focus:border-emerald-400"
                            placeholder="B 1234 XYZ" required>
                        <button type="button" id="btn-search-plat"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition flex items-center gap-2">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </div>
                    <p id="plat-msg" class="mt-1 text-xs hidden"></p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Pemilik <span class="text-red-500">*</span></label>
                        <input type="text" id="nama_pemilik" name="nama_pemilik" value="{{ old('nama_pemilik') }}"
                            class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:border-emerald-400"
                            placeholder="Sesuai STNK" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Merk <span class="text-red-500">*</span></label>
                        <input type="text" id="merk" name="merk" value="{{ old('merk') }}"
                            class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:border-emerald-400"
                            placeholder="Toyota, Mitsubishi..." required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis <span class="text-red-500">*</span></label>
                        <input type="text" id="jenis" name="jenis" value="{{ old('jenis') }}"
                            class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:border-emerald-400"
                            placeholder="Pick Up, Minibus..." required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tahun <span class="text-red-500">*</span></label>
                        <input type="number" id="tahun" name="tahun" value="{{ old('tahun') }}"
                            class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:border-emerald-400"
                            placeholder="2020" min="1990" max="{{ date('Y') }}" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Daftar <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_daftar" value="{{ old('tanggal_daftar', date('Y-m-d')) }}"
                            class="w-full px-4 py-2 border border-slate-200 rounded-xl text-sm focus:border-emerald-400" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-2">Jenis Uji <span class="text-red-500">*</span></label>
                        <div class="flex gap-4 mt-1">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" id="type_baru" name="vehicle_type" value="baru"
                                    {{ old('vehicle_type') === 'baru' ? 'checked' : '' }}
                                    class="accent-emerald-600">
                                <span class="text-sm font-semibold text-slate-700">Uji Baru</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" id="type_lama" name="vehicle_type" value="lama"
                                    {{ old('vehicle_type', 'lama') === 'lama' ? 'checked' : '' }}
                                    class="accent-emerald-600">
                                <span class="text-sm font-semibold text-slate-700">Perpanjangan</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Dokumen --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-5">
            <div class="px-6 py-3 border-b border-slate-100">
                <h3 class="font-bold text-slate-800">Dokumen <span class="text-slate-400 text-xs font-normal">(opsional)</span></h3>
            </div>
            <div class="p-6 space-y-4">
                @foreach([
                'ktp' => ['label' => 'KTP', 'icon' => 'fa-id-card'],
                'stnk' => ['label' => 'STNK', 'icon' => 'fa-file-alt'],
                'srut' => ['label' => 'SRUT', 'icon' => 'fa-file-contract'],
                'kartu_uji' => ['label' => 'Kartu Uji', 'icon' => 'fa-address-card'],
                'sertifikat_uji' => ['label' => 'Sertifikat Uji', 'icon' => 'fa-certificate'],
                ] as $field => $meta)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-emerald-100 flex items-center justify-center">
                            <i class="fas {{ $meta['icon'] }} text-emerald-600 text-sm"></i>
                        </div>
                        <span class="text-sm font-semibold text-slate-700">{{ $meta['label'] }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <label class="cursor-pointer text-xs bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold px-3 py-1.5 rounded-lg transition flex items-center gap-1" title="Ambil foto dari kamera">
                            <i class="fas fa-camera"></i>
                            <input type="file" name="{{ $field }}" accept="image/*,application/pdf"
                                capture="environment" class="hidden doc-input" data-field="{{ $field }}">
                        </label>
                        <label class="cursor-pointer text-xs bg-emerald-100 hover:bg-emerald-200 text-emerald-700 font-semibold px-3 py-1.5 rounded-lg transition flex items-center gap-1">
                            <i class="fas fa-upload"></i> Upload
                            <input type="file" name="{{ $field }}" accept="image/*,application/pdf"
                                class="hidden doc-input" data-field="{{ $field }}">
                        </label>
                        <span id="preview-{{ $field }}" class="text-xs text-slate-400 italic max-w-24 truncate"></span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <button type="submit"
            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-2xl transition text-sm">
            <i class="fas fa-save mr-2"></i>Simpan Pendaftaran Offline
        </button>

    </form>
</div>

<script>
    // ── Search plat & auto-fill ──────────────────────────────────────────
    document.getElementById('btn-search-plat').addEventListener('click', function() {
        const plat = document.getElementById('no_plat').value.trim();
        const msg = document.getElementById('plat-msg');
        const badge = document.getElementById('autofill-badge');

        if (!plat) {
            showMsg('Masukkan nomor plat dulu.', 'red');
            return;
        }

        this.disabled = true;
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencari...';

        fetch(`{{ route('admin.pendaftaran.search-plat') }}?plat=${encodeURIComponent(plat)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(r => r.json())
            .then(data => {
                if (data.found) {
                    // Auto-fill semua field
                    document.getElementById('nama_pemilik').value = data.nama_pemilik ?? '';
                    document.getElementById('merk').value = data.merk ?? '';
                    document.getElementById('jenis').value = data.jenis ?? '';
                    document.getElementById('tahun').value = data.tahun ?? '';

                    // Set vehicle_type radio
                    const radio = document.querySelector(`input[name="vehicle_type"][value="${data.vehicle_type}"]`);
                    if (radio) radio.checked = true;

                    // Set user dropdown
                    const select = document.getElementById('user_id');
                    if (data.user_id) {
                        select.value = data.user_id;
                    }

                    badge.classList.remove('hidden');
                    showMsg('Data kendaraan ditemukan dan di-auto-fill.', 'green');
                } else {
                    badge.classList.add('hidden');
                    showMsg('Plat tidak ditemukan, silakan isi manual.', 'yellow');
                }
            })
            .catch(() => showMsg('Gagal menghubungi server.', 'red'))
            .finally(() => {
                this.disabled = false;
                this.innerHTML = '<i class="fas fa-search"></i> Cari';
            });
    });

    // Bisa juga trigger dengan Enter di input plat
    document.getElementById('no_plat').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('btn-search-plat').click();
        }
    });

    function showMsg(text, color) {
        const colors = {
            green: 'text-emerald-600',
            red: 'text-red-500',
            yellow: 'text-yellow-600',
        };
        const msg = document.getElementById('plat-msg');
        msg.textContent = text;
        msg.className = `mt-1 text-xs ${colors[color] ?? 'text-slate-500'}`;
        msg.classList.remove('hidden');
    }

    // ── Preview nama file dokumen ────────────────────────────────────────
    document.querySelectorAll('.doc-input').forEach(input => {
        input.addEventListener('change', function() {
            const field = this.dataset.field;
            if (this.files.length > 0) {
                document.getElementById('preview-' + field).textContent = this.files[0].name;
                document.querySelectorAll(`.doc-input[data-field="${field}"]`).forEach(el => {
                    if (el !== this) el.value = '';
                });
            }
        });
    });
</script>
@endsection