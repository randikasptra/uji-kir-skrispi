<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Uji KIR | Dinas Perhubungan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 font-sans">

    <!-- Navigation Bar - Role Based -->
    @php
    use Illuminate\Support\Facades\Auth;
    $user = Auth::user();
    $role = $user ? $user->role : 'guest';
    @endphp

    <nav class="bg-green-700/95 text-white sticky top-0 z-50 shadow-md backdrop-blur-md">
        <div class="container mx-auto flex justify-between items-center p-4">
            <!-- Logo -->
            <div class="flex items-center space-x-3 group cursor-pointer">
                <div class="bg-white p-2 rounded-lg text-green-700 group-hover:rotate-12 transition-transform">
                    <i class="fas fa-bus-alt text-xl"></i>
                </div>
                <div class="leading-tight">
                    <h1 class="font-extrabold text-lg tracking-tight">Uji KIR Digital</h1>
                    <p class="text-[10px] uppercase tracking-widest opacity-80">Dishub Kota Tasikmalaya</p>
                </div>
            </div>

            <!-- Menu Links - Sama untuk semua role -->
            <div class="hidden md:flex items-center space-x-6 font-medium">
                <a href="#tentang" class="hover:text-green-300 transition-colors">Tentang</a>
                <a href="#parameter" class="hover:text-green-300 transition-colors">Parameter</a>
                <a href="#manfaat" class="hover:text-green-300 transition-colors">Manfaat</a>
            </div>

            <!-- Tombol berdasarkan Role -->
            <div class="flex items-center space-x-3">

                {{-- GUEST (Belum Login) --}}
                @if($role == 'guest')
                <a href="{{ url('/login') }}"
                    class="px-4 py-2 rounded-lg font-semibold hover:bg-green-600 transition">
                    <i class="fas fa-sign-in-alt mr-1"></i> Masuk
                </a>
                <a href="{{ url('/register') }}"
                    class="bg-orange-500 px-5 py-2 rounded-full font-bold shadow-lg hover:bg-orange-600 transition-all active:scale-95">
                    <i class="fas fa-user-plus mr-1"></i> Daftar
                </a>

                {{-- USER (Pemilik Kendaraan) --}}
                @elseif($role == 'user')
                <a href="{{ url('/user/dashboard') }}"
                    class="bg-white text-green-700 px-5 py-2 rounded-full font-bold shadow-sm hover:bg-green-50 transition-all flex items-center gap-2">
                    <i class="fas fa-tachometer-alt"></i> Dashboard User
                </a>
                <form method="POST" action="{{ url('/logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-lg font-semibold hover:bg-red-600 transition">
                        <i class="fas fa-sign-out-alt mr-1"></i> Keluar
                    </button>
                </form>

                {{-- OPERATOR (Penguji) --}}
                @elseif($role == 'operator')
                <a href="{{ url('/operator/dashboard') }}"
                    class="bg-white text-green-700 px-5 py-2 rounded-full font-bold shadow-sm hover:bg-green-50 transition-all flex items-center gap-2">
                    <i class="fas fa-clipboard-list"></i> Dashboard Operator
                </a>
                <form method="POST" action="{{ url('/logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-lg font-semibold hover:bg-red-600 transition">
                        <i class="fas fa-sign-out-alt mr-1"></i> Keluar
                    </button>
                </form>

                {{-- ADMIN --}}
                @elseif($role == 'admin')
                <a href="{{ url('/admin/dashboard') }}"
                    class="bg-white text-green-700 px-5 py-2 rounded-full font-bold shadow-sm hover:bg-green-50 transition-all flex items-center gap-2">
                    <i class="fas fa-chart-line"></i> Dashboard Admin
                </a>
                <form method="POST" action="{{ url('/logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-lg font-semibold hover:bg-red-600 transition">
                        <i class="fas fa-sign-out-alt mr-1"></i> Keluar
                    </button>
                </form>
                @endif

            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-white focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-green-800 px-4 pb-4">
            <a href="#tentang" class="block py-2 hover:text-green-300">Tentang</a>
            <a href="#parameter" class="block py-2 hover:text-green-300">Parameter</a>
            <a href="#manfaat" class="block py-2 hover:text-green-300">Manfaat</a>
        </div>
    </nav>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>

    <section class="relative bg-green-900 text-white py-24 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg class="h-full w-full" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0 100 L100 0 L100 100 Z"></path>
            </svg>
        </div>

        <div class="container mx-auto text-center px-4 relative z-10">
            <span class="bg-green-600/30 text-green-200 px-4 py-1.5 rounded-full text-sm font-semibold mb-6 inline-block border border-green-500/30">
                <i class="fas fa-check-circle mr-2"></i>Standar Kemenhub RI
            </span>
            <h1 class="text-4xl md:text-6xl font-black mb-6 leading-tight">
                Modernisasi Pengujian <br><span class="text-green-400">Kendaraan Bermotor</span>
            </h1>
            <p class="text-lg md:text-xl mb-10 max-w-2xl mx-auto text-green-100/90 leading-relaxed">
                Wujudkan keselamatan jalan raya melalui sistem pengujian transparan berbasis <strong>Optical Character Recognition (OCR)</strong>.
            </p>
            @guest
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('register') }}" class="bg-white text-green-800 px-10 py-4 rounded-xl font-bold text-lg hover:shadow-[0_0_20px_rgba(255,255,255,0.3)] transition-all flex items-center justify-center">
                    <i class="fas fa-clipboard-list mr-2"></i> Daftar Uji Sekarang
                </a>
            </div>
            @endguest
        </div>
    </section>

    <section id="tentang" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="md:w-1/2">
                    <div class="relative">
                        <div class="absolute -top-4 -left-4 w-24 h-24 bg-green-100 rounded-full -z-10"></div>
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Menjamin Kelayakan, <br>Melindungi Nyawa.</h2>
                        <p class="text-gray-600 leading-relaxed mb-6">
                            Uji KIR adalah mandat hukum bagi kendaraan angkutan orang dan barang. Proses ini memastikan setiap komponen teknis bekerja optimal guna meminimalisir risiko kecelakaan di jalan raya.
                        </p>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="border-l-4 border-green-600 pl-4">
                                <span class="block font-bold text-xl">Setiap 6 Bulan</span>
                                <span class="text-sm text-gray-500 font-medium uppercase">Interval Pengujian</span>
                            </div>
                            <div class="border-l-4 border-green-600 pl-4">
                                <span class="block font-bold text-xl">UU No. 22</span>
                                <span class="text-sm text-gray-500 font-medium uppercase">Dasar Hukum</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="md:w-1/2 bg-slate-100 p-8 rounded-3xl border border-dashed border-gray-300">
                    <div class="flex items-start space-x-4">
                        <div class="text-green-600 mt-1"><i class="fas fa-quote-left text-3xl"></i></div>
                        <p class="italic text-gray-700 text-lg">
                            "Keselamatan bukan hanya tentang mematuhi aturan, tapi tentang memastikan Anda dan orang lain pulang dengan selamat setiap hari."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="parameter" class="py-20 bg-slate-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">8 Parameter Inspeksi Utama</h2>
                <p class="text-gray-500">Standar pemeriksaan teknis menyeluruh kendaraan bermotor</p>
                <div class="w-24 h-1.5 bg-green-600 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:border-green-500 hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-green-50 text-green-600 rounded-xl flex items-center justify-center mb-6 group-hover:bg-green-600 group-hover:text-white transition-colors">
                        <i class="fas fa-lightbulb text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Penerangan</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Intensitas cahaya lampu utama dan fungsi lampu isyarat.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:border-green-500 hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-green-50 text-green-600 rounded-xl flex items-center justify-center mb-6 group-hover:bg-green-600 group-hover:text-white transition-colors">
                        <i class="fas fa-tachometer-alt text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Akurasi Kecepatan</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Kalibrasi speedometer terhadap kecepatan roda riil.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:border-green-500 hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-green-50 text-green-600 rounded-xl flex items-center justify-center mb-6 group-hover:bg-green-600 group-hover:text-white transition-colors">
                        <i class="fas fa-dharmachakra text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Sistem Kemudi</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Pemeriksaan *play* setir dan kestabilan roda depan (side slip).</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:border-green-500 hover:shadow-xl transition-all group">
                    <div class="w-14 h-14 bg-green-50 text-green-600 rounded-xl flex items-center justify-center mb-6 group-hover:bg-green-600 group-hover:text-white transition-colors">
                        <i class="fas fa-stop-circle text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg mb-2">Efisiensi Rem</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Daya pengereman total dan keseimbangan rem kiri-kanan.</p>
                </div>

            </div>
        </div>
    </section>

    <section id="manfaat" class="py-20 bg-green-800 text-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-16">Mengapa Menggunakan Sistem Digital?</h2>
            <div class="grid md:grid-cols-3 gap-12">
                <div class="bg-green-700/50 p-8 rounded-3xl border border-green-600 text-center">
                    <i class="fas fa-bolt text-4xl text-yellow-400 mb-6"></i>
                    <h3 class="text-xl font-bold mb-4">Efisiensi Waktu</h3>
                    <p class="text-green-100/80">Booking jadwal secara online. Tidak perlu lagi datang subuh untuk mengantre fisik.</p>
                </div>
                <div class="bg-green-700/50 p-8 rounded-3xl border border-green-600 text-center">
                    <i class="fas fa-shield-alt text-4xl text-blue-400 mb-6"></i>
                    <h3 class="text-xl font-bold mb-4">Data Akurat (OCR)</h3>
                    <p class="text-green-100/80">Teknologi pengenalan plat otomatis meminimalisir kesalahan input data petugas.</p>
                </div>
                <div class="bg-green-700/50 p-8 rounded-3xl border border-green-600 text-center">
                    <i class="fas fa-history text-4xl text-orange-400 mb-6"></i>
                    <h3 class="text-xl font-bold mb-4">Riwayat Digital</h3>
                    <p class="text-green-100/80">Akses hasil uji kapan saja. Transparansi data untuk pemilik kendaraan.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-slate-900 text-gray-300 py-12 border-t border-slate-800">
        <div class="container mx-auto px-4 text-center">
            <div class="mb-8 flex justify-center space-x-6">
                <a href="#" class="hover:text-white transition"><i class="fab fa-facebook-f text-xl"></i></a>
                <a href="#" class="hover:text-white transition"><i class="fab fa-instagram text-xl"></i></a>
                <a href="#" class="hover:text-white transition"><i class="fab fa-youtube text-xl"></i></a>
            </div>
            <p class="font-semibold text-white">Dinas Perhubungan Kota Tasikmalaya</p>
            <p class="text-sm mt-2 opacity-60">Jl. Ir. H. Juanda No. 191, Kota Tasikmalaya, Jawa Barat</p>
            <div class="mt-8 pt-8 border-t border-slate-800 text-xs">
                <p>&copy; 2026 Tugas Akhir / Skripsi - Muhammad Randika Saputra (2203010535)</p>
                <p class="mt-1">Informatika - Universitas Perjuangan Tasikmalaya</p>
            </div>
        </div>
    </footer>

</body>

</html>