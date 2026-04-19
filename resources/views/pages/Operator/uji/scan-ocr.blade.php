@extends('layouts.operator')

@section('page-title', 'Scan Plat Nomor')
@section('page-subtitle', 'Scan atau ketik plat untuk memulai pengujian')

@section('content')
<div class="max-w-lg space-y-5">

    <a href="{{ route('operator.antrian') }}"
        class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
        <i class="fas fa-arrow-left text-xs"></i> Kembali ke Antrian
    </a>

    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl text-sm">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ $errors->first('no_plat') }}
    </div>
    @endif

    {{-- Kamera OCR --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-3 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-800">Kamera</h3>
            <div class="flex gap-2">
                <button id="btn-start-cam"
                    class="text-xs bg-blue-600 hover:bg-blue-700 text-white font-semibold px-3 py-1.5 rounded-lg transition">
                    <i class="fas fa-camera mr-1"></i> Buka Kamera
                </button>
                <button id="btn-snap" disabled
                    class="text-xs bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-3 py-1.5 rounded-lg transition disabled:opacity-40">
                    <i class="fas fa-circle mr-1"></i> Ambil Foto
                </button>
            </div>
        </div>
        <div class="p-4 space-y-3">

            {{-- Video feed --}}
            <div class="relative bg-slate-900 rounded-xl overflow-hidden aspect-video">
                <video id="video" autoplay playsinline
                    class="w-full h-full object-cover hidden"></video>
                <canvas id="canvas" class="hidden"></canvas>

                <div id="cam-placeholder" class="absolute inset-0 flex flex-col items-center justify-center text-slate-500">
                    <i class="fas fa-camera text-4xl mb-2 text-slate-600"></i>
                    <p class="text-sm">Klik "Buka Kamera" untuk scan plat</p>
                </div>

                {{-- Overlay guide — posisi & ukuran match dengan crop JS --}}
                <div id="cam-guide" class="hidden absolute inset-0 pointer-events-none"
                    style="display:none; align-items:center; justify-content:center; padding-bottom: 12%">
                    <div class="border-2 border-yellow-400 rounded-lg flex items-center justify-center"
                        style="width:80%; height:28%; position:absolute; top:50%; left:50%; transform:translate(-50%, -60%)">
                        <span class="text-yellow-400 text-xs font-semibold bg-black/40 px-2 py-1 rounded">
                            Arahkan plat nomor ke sini
                        </span>
                    </div>
                </div>
            </div>

            {{-- Preview hasil crop --}}
            <div id="preview-container" class="hidden">
                <img id="preview-img" class="w-full rounded-xl border border-slate-200" src="" alt="Preview">
                <p class="text-xs text-slate-400 text-center mt-1" id="preview-status">
                    Foto diambil — OCR sedang memproses...
                </p>
            </div>

            {{-- Hasil OCR --}}
            <div id="ocr-result" class="hidden bg-blue-50 border border-blue-200 rounded-xl p-3 text-center">
                <p class="text-xs text-blue-500 font-semibold mb-1">Plat terdeteksi (bisa diedit):</p>
                <input id="ocr-text"
                    class="w-full text-center text-2xl font-bold text-blue-700 font-mono tracking-widest
                           bg-white border-2 border-blue-300 rounded-lg px-3 py-2 focus:outline-none
                           focus:border-blue-500 uppercase"
                    type="text" value="" maxlength="12">
                <p class="text-xs text-slate-400 mt-1">
                    <i class="fas fa-info-circle"></i> Koreksi jika ada huruf yang salah
                </p>
                <button id="btn-use-ocr"
                    class="mt-2 text-xs bg-blue-600 text-white font-semibold px-4 py-1.5 rounded-lg hover:bg-blue-700 transition">
                    Gunakan hasil ini
                </button>
            </div>

        </div>
    </div>

    {{-- Input Manual --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-3 border-b border-slate-100">
            <h3 class="font-bold text-slate-800">Input Manual</h3>
        </div>
        <div class="p-6">
            <form action="{{ route('operator.scan-plat.cari') }}" method="POST" id="form-cari">
                @csrf
                <label class="block text-xs font-semibold text-slate-600 mb-2">Nomor Plat</label>
                <div class="flex gap-3">
                    <input type="text" id="input-plat" name="no_plat"
                        value="{{ old('no_plat') }}"
                        class="flex-1 px-4 py-3 border border-slate-200 rounded-xl text-lg font-mono font-bold uppercase tracking-widest focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
                        placeholder="B 1234 XYZ"
                        required>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl transition">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <p class="text-xs text-slate-400 mt-2">Ketik plat nomor kendaraan yang akan diuji</p>
            </form>
        </div>
    </div>

</div>

<script>
    let stream = null;

    // ── Kamera ──────────────────────────────────────────────────────────
    document.getElementById('btn-start-cam').addEventListener('click', async function() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: 'environment',
                    width: {
                        ideal: 1280
                    },
                    height: {
                        ideal: 720
                    }
                }
            });
            const video = document.getElementById('video');
            video.srcObject = stream;
            video.classList.remove('hidden');
            document.getElementById('cam-placeholder').classList.add('hidden');

            // Tampilkan guide box
            const guide = document.getElementById('cam-guide');
            guide.style.display = 'flex';

            document.getElementById('btn-snap').disabled = false;
            this.innerHTML = '🟢 Kamera aktif';
            this.disabled = true;
        } catch (err) {
            alert('Tidak dapat mengakses kamera: ' + err.message);
        }
    });

    // ── Ambil foto & proses OCR ─────────────────────────────────────────
    document.getElementById('btn-snap').addEventListener('click', function() {
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const ctx = canvas.getContext('2d');

        const vw = video.videoWidth;
        const vh = video.videoHeight;

        // Crop area sesuai guide box (80% lebar, 28% tinggi, posisi tengah-atas)
        const cropW = Math.floor(vw * 0.80);
        const cropH = Math.floor(vh * 0.28);
        const cropX = Math.floor((vw - cropW) / 2);
        const cropY = Math.floor(vh * 0.36); // sedikit di atas tengah

        canvas.width = cropW;
        canvas.height = cropH;
        ctx.drawImage(video, cropX, cropY, cropW, cropH, 0, 0, cropW, cropH);

        // Scale 2x — EasyOCR lebih akurat dengan gambar yang lebih besar
        const scaleCanvas = document.createElement('canvas');
        scaleCanvas.width = cropW * 2;
        scaleCanvas.height = cropH * 2;
        const scaleCtx = scaleCanvas.getContext('2d');
        scaleCtx.imageSmoothingEnabled = true;
        scaleCtx.imageSmoothingQuality = 'high';
        scaleCtx.drawImage(canvas, 0, 0, scaleCanvas.width, scaleCanvas.height);

        const imageData = scaleCanvas.toDataURL('image/jpeg', 0.95);

        // Tampilkan preview hasil crop
        document.getElementById('preview-img').src = imageData;
        document.getElementById('preview-container').classList.remove('hidden');
        document.getElementById('preview-status').textContent = 'Foto diambil — OCR sedang memproses...';
        document.getElementById('ocr-result').classList.add('hidden');

        fetch('{{ route("operator.scan-plat.ocr") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    image: imageData
                })
            })
            .then(r => r.json())
            .then(data => {
                document.getElementById('preview-status').textContent = 'Foto diambil — selesai diproses.';
                if (data.plat) {
                    document.getElementById('ocr-text').value = data.plat;
                    document.getElementById('ocr-result').classList.remove('hidden');
                } else {
                    alert('OCR tidak berhasil mendeteksi plat. Silakan input manual.');
                }
            })
            .catch(() => {
                document.getElementById('preview-status').textContent = 'Gagal memproses OCR.';
                alert('Gagal memproses OCR. Gunakan input manual.');
            });
    });

    // ── Pakai hasil OCR → isi input manual ─────────────────────────────
    document.getElementById('btn-use-ocr').addEventListener('click', function() {
        const plat = document.getElementById('ocr-text').value.toUpperCase().trim();
        if (!plat) {
            alert('Plat kosong, silakan isi manual.');
            return;
        }
        document.getElementById('input-plat').value = plat;
        document.getElementById('form-cari').submit();
    });

    // ── Auto uppercase saat mengetik di input OCR ───────────────────────
    document.getElementById('ocr-text').addEventListener('input', function() {
        this.value = this.value.toUpperCase();
    });
</script>
@endsection