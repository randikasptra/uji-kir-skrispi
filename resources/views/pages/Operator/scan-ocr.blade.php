<x-operator-layout>
    <div class="max-w-2xl mx-auto py-8 px-4">
        <h1 class="text-xl font-semibold text-gray-800 mb-6">Scan Plat Nomor Kendaraan</h1>

        @if(session('warning'))
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg px-4 py-3 mb-4">
                {{ session('warning') }}
                @if(session('plat_ocr'))
                    <p class="text-sm mt-1">Hasil OCR: {{ session('plat_ocr') }}</p>
                @endif
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="mb-4">
                <video id="camera" autoplay playsinline class="w-full rounded-lg bg-gray-100 aspect-video object-cover hidden"></video>
                <canvas id="canvas" class="hidden"></canvas>
                <img id="preview" class="w-full rounded-lg hidden aspect-video object-cover" />
                <div id="placeholder" class="w-full aspect-video bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-sm">
                    Belum ada foto
                </div>
            </div>

            <div class="flex gap-3 mb-6">
                <button type="button" onclick="bukaKamera()" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium py-2.5 rounded-lg transition">
                    📷 Buka Kamera
                </button>
                <button type="button" id="btnCapture" onclick="ambilFoto()" disabled class="flex-1 bg-gray-200 text-gray-500 text-sm font-medium py-2.5 rounded-lg transition disabled:cursor-not-allowed">
                    📸 Ambil Foto
                </button>
            </div>

            <form method="POST" action="{{ route('operator.scan.proses') }}" enctype="multipart/form-data" id="formScan">
                @csrf
                <input type="file" name="foto_kendaraan" id="inputFoto" accept="image/*" class="hidden" />
                
                <div class="border-t border-gray-100 pt-4 mb-4">
                    <label class="text-sm text-gray-500 block mb-2">📁 Atau upload foto dari galeri:</label>
                    <input type="file" id="inputUpload" accept="image/*" onchange="handleFileUpload(this)" class="w-full text-sm text-gray-600 border border-gray-200 rounded-lg px-3 py-2" />
                </div>

                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2.5 rounded-lg text-sm transition">
                    🔍 Proses OCR & Cari Kendaraan
                </button>
            </form>
        </div>
    </div>

    <script>
        let stream = null;

        function handleFileUpload(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const dt = new DataTransfer();
                dt.items.add(file);
                document.getElementById('inputFoto').files = dt.files;
                
                const preview = document.getElementById('preview');
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
                document.getElementById('placeholder').classList.add('hidden');
                
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                    document.getElementById('camera').classList.add('hidden');
                }
            }
        }

        async function bukaKamera() {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
            const video = document.getElementById('camera');
            video.srcObject = stream;
            video.classList.remove('hidden');
            document.getElementById('placeholder').classList.add('hidden');
            document.getElementById('btnCapture').disabled = false;
            document.getElementById('btnCapture').classList.replace('bg-gray-200', 'bg-blue-600');
            document.getElementById('btnCapture').classList.replace('text-gray-500', 'text-white');
        }

        function ambilFoto() {
            const video = document.getElementById('camera');
            const canvas = document.getElementById('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);

            canvas.toBlob(function(blob) {
                const file = new File([blob], 'foto_plat.jpg', { type: 'image/jpeg' });
                const dt = new DataTransfer();
                dt.items.add(file);
                document.getElementById('inputFoto').files = dt.files;

                const preview = document.getElementById('preview');
                preview.src = URL.createObjectURL(blob);
                preview.classList.remove('hidden');
                video.classList.add('hidden');

                if (stream) stream.getTracks().forEach(t => t.stop());
            }, 'image/jpeg');
        }
    </script>
</x-operator-layout>