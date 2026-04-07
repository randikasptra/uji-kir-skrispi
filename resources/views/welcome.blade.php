<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Uji KIR | Dinas Perhubungan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">

    <!-- Navbar -->
    <nav class="bg-green-700 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <i class="fas fa-car text-2xl"></i>
                <h1 class="font-bold text-xl">Uji KIR Kendaraan</h1>
            </div>
            <div class="space-x-4">
                <a href="#tentang" class="hover:text-green-200 transition">Tentang</a>
                <a href="#parameter" class="hover:text-green-200 transition">Parameter Uji</a>
                <a href="#manfaat" class="hover:text-green-200 transition">Manfaat</a>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-white text-green-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-green-200 transition">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-white text-green-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                                Register
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-green-600 to-green-800 text-white py-20">
        <div class="container mx-auto text-center px-4">
            <h1 class="text-5xl font-bold mb-4">Sistem Informasi Uji KIR</h1>
            <p class="text-xl mb-6 max-w-2xl mx-auto">Solusi digital untuk pengujian kendaraan bermotor yang cepat, akurat, dan terintegrasi dengan teknologi OCR</p>
            @guest
                <a href="{{ route('register') }}" class="bg-white text-green-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition inline-flex items-center">
                    <i class="fas fa-user-plus mr-2"></i>
                    Daftar Sekarang
                </a>
            @endguest
        </div>
    </section>

    <!-- Tentang Uji KIR -->
    <section id="tentang" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Apa Itu Uji KIR?</h2>
                <div class="w-20 h-1 bg-green-600 mx-auto mb-6"></div>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Uji KIR (Kelayakan Kendaraan Bermotor) adalah serangkaian kegiatan menguji dan/atau memeriksa 
                    komponen-komponen kendaraan bermotor, kereta gandengan, dan kereta tempelan sesuai dengan 
                    persyaratan teknis dan laik jalan.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Berdasarkan <strong>Undang-Undang Nomor 22 Tahun 2009</strong> dan <strong>Peraturan Pemerintah Nomor 55 Tahun 2012</strong>, 
                    uji KIR wajib dilaksanakan setiap 6 bulan sekali untuk menjamin keselamatan berkendara.
                </p>
            </div>
        </div>
    </section>

    <!-- 8 Parameter Uji KIR -->
    <section id="parameter" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-4">8 Parameter Uji KIR</h2>
            <div class="w-20 h-1 bg-green-600 mx-auto mb-12"></div>
            <div class="grid md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-lightbulb text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Sistem Penerangan</h3>
                    <p class="text-gray-500 text-sm">Lampu utama, sein, rem, mundur</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-tachometer-alt text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Kecepatan</h3>
                    <p class="text-gray-500 text-sm">Speedometer & indikator</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-steering-wheel text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Sistem Kemudi</h3>
                    <p class="text-gray-500 text-sm">Roda kemudi & sistem setir</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-oil-can text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Sistem Rem</h3>
                    <p class="text-gray-500 text-sm">Rem utama, parkir, & daya pengereman</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-car text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Karakteristik</h3>
                    <p class="text-gray-500 text-sm">Dimensi, bobot, & konstruksi</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-gas-pump text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Emisi Gas Buang</h3>
                    <p class="text-gray-500 text-sm">Kadar CO & HC</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-volume-up text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Kebisingan</h3>
                    <p class="text-gray-500 text-sm">Tingkat suara knalpot</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-tint text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Kaca & Wiper</h3>
                    <p class="text-gray-500 text-sm">Kaca depan, spion, & wiper</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Manfaat Digitalisasi -->
    <section id="manfaat" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-4">Manfaat Digitalisasi Uji KIR</h2>
            <div class="w-20 h-1 bg-green-600 mx-auto mb-12"></div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clock text-green-600 text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-2">Lebih Cepat</h3>
                    <p class="text-gray-600">Pendaftaran online mengurangi antrean dan mempercepat proses pelayanan</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-database text-green-600 text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-2">Data Terintegrasi</h3>
                    <p class="text-gray-600">Seluruh riwayat uji tersimpan rapi dan mudah diakses kapan saja</p>
                </div>
                <div class="text-center">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-camera text-green-600 text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-2">OCR Plat Nomor</h3>
                    <p class="text-gray-600">Identifikasi kendaraan otomatis untuk mempercepat verifikasi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-green-700 text-white py-16">
        <div class="container mx-auto text-center px-4">
            <h2 class="text-3xl font-bold mb-4">Siap Mengikuti Uji KIR?</h2>
            <p class="text-lg mb-6 max-w-xl mx-auto">Daftarkan kendaraan Anda sekarang dan dapatkan pelayanan terbaik dari Dinas Perhubungan</p>
            @guest
                <a href="{{ route('register') }}" class="bg-white text-green-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition inline-flex items-center">
                    <i class="fas fa-car mr-2"></i>
                    Daftar Kendaraan
                </a>
            @else
                <a href="{{ url('/dashboard') }}" class="bg-white text-green-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition inline-flex items-center">
                    <i class="fas fa-tachometer-alt mr-2"></i>
                    Dashboard
                </a>
            @endauth
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2026 Sistem Informasi Uji KIR - Dinas Perhubungan Kota Tasikmalaya</p>
            <p class="text-gray-400 text-sm mt-2">Skripsi - Muhammad Randika Saputra (2203010535)</p>
        </div>
    </footer>

</body>
</html>