@extends('layouts.operator')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow p-6">
        <h1 class="text-xl font-semibold text-gray-800 mb-1">Scan Plat Nomor</h1>
        <p class="text-sm text-gray-500 mb-6">Gunakan kamera atau upload foto plat nomor kendaraan</p>

        @if(session('warning'))
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg px-4 py-3 mb-4">
                {{ session('warning') }}
                @if(session('plat_ocr'))
                    <p class="mt-1 font-medium">Hasil OCR: {{ session('plat_ocr') }}</p>
                @endif
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 mb-4">
                {{ session('error') }}
            </div>
        @endif

        {{-- Tab pilihan --}}
        <div class="flex gap-2 mb-5">
            <button onclick="switchTab('kamera')" id="tab-kamera"
                class="flex-1 py-2 text-sm font-medium rounded-lg bg-emerald-600 text-white transition">
                Buka Kamera
            </button>
            <button onclick="switchTab('upload')" id="tab-upload"
                class="flex-1 py-2 text-sm font-medium rounded-lg border border-gray-200 text-gray-600 transition">
                Upload File
            </button>
        </div>

        <form method="POST" action="{{ route('operator.uji.scan.proses') }}"
              enctype="multipart/form-data" id="formScan">
            @csrf
            <input type="file" name="foto_kendaraan" id="inputFile" accept="image/*" class="hidden" />

            {{-- Panel Kamera --}}
            <div id="panel-kamera">
                <div class="relative bg-gray-900 rounded-xl overflow-hidden mb-3" style="aspect-ratio:16/9">
                    <video id="videoEl" autoplay playsinline
                        class="w-full h-full object-cover"></video>
                    <canvas id="canvasEl" class="hidden"></canvas>
                    <img id="previewKamera" class="hidden w-full h-full object-cover absolute inset-0" />

                    {{-- Placeholder sebelum kamera aktif --}}
                    <div id="placeholderKamera"
                        class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 gap-2">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                            <circle cx="12" cy="13" r="4"/>
                        </svg>
                        <span class="text-sm">Kamera belum aktif</span>
                    </div>
                </div>

                <div class="flex gap-2 mb-4">
                    <button type="button" onclick="bukaKamera()" id="btnBukaKamera"
                        class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white text-sm py-2.5 rounded-lg transition">
                        Aktifkan Kamera
                    </button>
                    <button type="button" onclick="ambilFoto()" id="btnCapture" disabled
                        class="flex-1 bg-gray-200 text-gray-400 text-sm py-2.5 rounded-lg transition disabled:cursor-not-allowed">
                        Ambil Foto
                    </button>
                    <button type="button" onclick="resetKamera()" id="btnReset"
                        class="hidden px-4 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm py-2.5 rounded-lg transition">
                        Ulangi
                    </button>
                </div>
            </div>

            {{-- Panel Upload --}}
            <div id="panel-upload" class="hidden">
                <div id="dropzone"
                    class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center mb-4 cursor-pointer hover:border-emerald-400 transition"
                    onclick="document.getElementById('inputUpload').click()">
                    <svg class="mx-auto mb-2 text-gray-400" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="17 8 12 3 7 8"/>
                        <line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                    <p class="text-sm text-gray-500">Klik untuk pilih foto</p>
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG maksimal 5MB</p>
                </div>
                <input type="file" id="inputUpload" accept="image/*" class="hidden"
                    onchange="previewUpload(this)" />
                <img id="previewUpload" class="hidden w-full rounded-xl mb-4 max-h-56 object-contain" />
            </div>

            {{-- Tombol Submit --}}
            <button type="submit" id="btnSubmit" disabled
                class="w-full bg-emerald-600 text-white font-medium py-3 rounded-xl text-sm transition disabled:opacity-50 disabled:cursor-not-allowed">
                Proses OCR & Cari Kendaraan
            </button>
        </form>

        {{-- Petunjuk --}}
        <div class="mt-5 p-4 bg-gray-50 rounded-xl">
            <p class="text-xs font-medium text-gray-600 mb-2">Tips agar OCR akurat:</p>
            <ul class="text-xs text-gray-500 space-y-1 list-disc list-inside">
                <li>Foto plat harus jelas, tidak blur</li>
                <li>Pencahayaan cukup, hindari backlight</li>
                <li>Posisikan plat di tengah frame</li>
                <li>Jarak ideal 30–60 cm dari plat</li>
            </ul>
        </div>
    </div>
</div>

<script>
let stream = null;
let fotoSiap = false;

function switchTab(tab) {
    const isKamera = tab === 'kamera';
    document.getElementById('panel-kamera').classList.toggle('hidden', !isKamera);
    document.getElementById('panel-upload').classList.toggle('hidden', isKamera);
    document.getElementById('tab-kamera').className = 'flex-1 py-2 text-sm font-medium rounded-lg transition ' +
        (isKamera ? 'bg-emerald-600 text-white' : 'border border-gray-200 text-gray-600');
    document.getElementById('tab-upload').className = 'flex-1 py-2 text-sm font-medium rounded-lg transition ' +
        (!isKamera ? 'bg-emerald-600 text-white' : 'border border-gray-200 text-gray-600');

    // Stop kamera kalau pindah ke upload
    if (!isKamera && stream) {
        stream.getTracks().forEach(t => t.stop());
        stream = null;
    }
    fotoSiap = false;
    document.getElementById('btnSubmit').disabled = true;
}

async function bukaKamera() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'environment', width: { ideal: 1280 } }
        });
        const video = document.getElementById('videoEl');
        video.srcObject = stream;
        video.classList.remove('hidden');
        document.getElementById('placeholderKamera').classList.add('hidden');

        const btnCapture = document.getElementById('btnCapture');
        btnCapture.disabled = false;
        btnCapture.className = 'flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm py-2.5 rounded-lg transition';

        document.getElementById('btnBukaKamera').textContent = 'Kamera Aktif';
    } catch (e) {
        alert('Tidak bisa akses kamera: ' + e.message);
    }
}

function ambilFoto() {
    const video = document.getElementById('videoEl');
    const canvas = document.getElementById('canvasEl');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);

    canvas.toBlob(function(blob) {
        const file = new File([blob], 'plat_scan.jpg', { type: 'image/jpeg' });
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('inputFile').files = dt.files;

        // Tampilkan preview
        const preview = document.getElementById('previewKamera');
        preview.src = URL.createObjectURL(blob);
        preview.classList.remove('hidden');
        video.classList.add('hidden');
        document.getElementById('btnReset').classList.remove('hidden');
        document.getElementById('btnCapture').disabled = true;

        // Stop kamera
        if (stream) stream.getTracks().forEach(t => t.stop());

        fotoSiap = true;
        document.getElementById('btnSubmit').disabled = false;
    }, 'image/jpeg', 0.95);
}

function resetKamera() {
    document.getElementById('previewKamera').classList.add('hidden');
    document.getElementById('previewKamera').src = '';
    document.getElementById('videoEl').classList.remove('hidden');
    document.getElementById('btnReset').classList.add('hidden');
    document.getElementById('placeholderKamera').classList.add('hidden');

    const btnCapture = document.getElementById('btnCapture');
    btnCapture.disabled = false;
    btnCapture.className = 'flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm py-2.5 rounded-lg transition';

    document.getElementById('btnSubmit').disabled = true;
    fotoSiap = false;

    // Buka ulang kamera
    bukaKamera();
}

function previewUpload(input) {
    if (input.files && input.files[0]) {
        // Salin ke input utama form
        const dt = new DataTransfer();
        dt.items.add(input.files[0]);
        document.getElementById('inputFile').files = dt.files;

        const preview = document.getElementById('previewUpload');
        preview.src = URL.createObjectURL(input.files[0]);
        preview.classList.remove('hidden');

        document.getElementById('dropzone').classList.add('hidden');
        document.getElementById('btnSubmit').disabled = false;
    }
}
</script>
@endsection