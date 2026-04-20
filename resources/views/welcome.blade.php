<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uji KIR Digital | Dishub Kota Tasikmalaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.3); }
        .gradient-text { background: linear-gradient(135deg, #059669 0%, #064e3b 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-gradient { background: radial-gradient(circle at top right, #ecfdf5, #f8fafc); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

    @php
    use Illuminate\Support\Facades\Auth;
    $user = Auth::user();
    $role = $user ? $user->role : 'guest';
    @endphp

    <nav class="fixed w-full z-50 px-4 py-4">
        <div class="max-w-7xl mx-auto glass rounded-2xl px-6 py-3 flex justify-between items-center shadow-sm">
            <div class="flex items-center gap-3 group cursor-pointer">
                <div class="bg-emerald-600 p-2 rounded-xl shadow-lg shadow-emerald-200 group-hover:rotate-12 transition-transform">
                    <i class="fas fa-truck-fast text-white text-xl"></i>
                </div>
                <div class="leading-tight">
                    <span class="font-extrabold text-xl tracking-tight text-slate-800">KIR<span class="text-emerald-600 italic">Digital</span></span>
                    <p class="text-[8px] uppercase tracking-[0.2em] font-bold text-slate-400">Kota Tasikmalaya</p>
                </div>
            </div>
            
            <div class="hidden md:flex items-center gap-8 font-semibold text-sm text-slate-600">
                <a href="#tentang" class="hover:text-emerald-600 transition-all">Tentang</a>
                <a href="#parameter" class="hover:text-emerald-600 transition-all">Parameter</a>
                <a href="#manfaat" class="hover:text-emerald-600 transition-all">Manfaat</a>
                
                <div class="h-6 w-[1px] bg-slate-200"></div>

                @if($role == 'guest')
                    <a href="{{ url('/login') }}" class="hover:text-emerald-600 transition-all">Masuk</a>
                    <a href="{{ url('/register') }}" class="bg-emerald-600 text-white px-6 py-2.5 rounded-xl hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-200 active:scale-95">Daftar</a>
                @else
                    @php
                        $dashboardUrl = match($role) {
                            'admin' => '/admin/dashboard',
                            'operator' => '/operator/dashboard',
                            default => '/user/dashboard',
                        };
                        $btnLabel = match($role) {
                            'admin' => 'Admin Panel',
                            'operator' => 'Workstation',
                            default => 'Dashboard',
                        };
                    @endphp
                    <div class="flex items-center gap-4">
                        <a href="{{ url($dashboardUrl) }}" class="bg-slate-900 text-white px-6 py-2.5 rounded-xl hover:bg-emerald-600 transition-all shadow-md flex items-center gap-2">
                            <i class="fas fa-layer-group text-xs"></i> {{ $btnLabel }}
                        </a>
                        <form method="POST" action="{{ url('/logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors">
                                <i class="fas fa-power-off"></i>
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <section class="relative pt-40 pb-24 overflow-hidden hero-gradient">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
            <div class="relative z-10">
                <span class="inline-block px-4 py-1.5 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold uppercase tracking-widest mb-6 border border-emerald-200">
                    <i class="fas fa-shield-check mr-2"></i>Standar Kemenhub RI
                </span>
                <h1 class="text-5xl md:text-7xl font-extrabold leading-[1.1] mb-6 text-slate-900 tracking-tight">
                    Uji Layak Jadi <br><span class="gradient-text text-6xl md:text-8xl">Lebih Cerdas.</span>
                </h1>
                <p class="text-lg text-slate-500 mb-10 leading-relaxed max-w-lg">
                    Modernisasi pengujian kendaraan bermotor di Kota Tasikmalaya dengan sistem transparan berbasis <strong>OCR Technology</strong> untuk verifikasi instan.
                </p>
                @if($role == 'guest')
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('register') }}" class="bg-slate-900 text-white px-10 py-4 rounded-2xl font-bold hover:bg-emerald-600 transition-all flex items-center gap-3 shadow-xl shadow-slate-200 active:scale-95">
                        Daftar Uji Sekarang <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                </div>
                @endif
            </div>
            <div class="relative">
                <div class="absolute -top-20 -right-20 w-80 h-80 bg-emerald-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
                <div class="glass p-4 rounded-[3rem] shadow-2xl rotate-2 relative z-10 border-white/40">
                    <img src="https://images.unsplash.com/photo-1519003722824-194d4455a60c?q=80&w=800&auto=format&fit=crop" class="rounded-[2.5rem] grayscale-[20%] hover:grayscale-0 transition-all duration-700" alt="Truck Inspection">
                </div>
                <div class="absolute -bottom-6 -left-6 glass p-6 rounded-2xl shadow-xl z-20 animate-bounce-slow">
                    <div class="flex items-center gap-4">
                        <div class="bg-emerald-100 p-3 rounded-xl text-emerald-600">
                            <i class="fas fa-clock-rotate-left"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase">Interval Uji</p>
                            <p class="font-extrabold text-slate-800">Setiap 6 Bulan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div class="space-y-6">
                    <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900">Menjamin Kelayakan, <br><span class="text-emerald-600">Melindungi Nyawa.</span></h2>
                    <p class="text-slate-500 leading-relaxed text-lg">Uji KIR bukan sekadar mandat hukum UU No. 22, melainkan komitmen untuk memastikan setiap komponen teknis kendaraan angkutan bekerja optimal demi keselamatan jalan raya.</p>
                    <div class="bg-slate-50 p-6 rounded-2xl border-l-4 border-emerald-600 italic text-slate-600 font-medium">
                        "Keselamatan bukan hanya tentang mematuhi aturan, tapi tentang memastikan Anda dan orang lain pulang dengan selamat."
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-8 rounded-[2rem] bg-emerald-50 text-center">
                        <i class="fas fa-calendar-check text-3xl text-emerald-600 mb-4"></i>
                        <h4 class="font-bold text-slate-800">Tepat Waktu</h4>
                        <p class="text-xs text-slate-500 mt-2">Booking jadwal online tanpa antre fisik.</p>
                    </div>
                    <div class="p-8 rounded-[2rem] bg-slate-900 text-center text-white">
                        <i class="fas fa-file-shield text-3xl text-emerald-400 mb-4"></i>
                        <h4 class="font-bold">Legal & Sah</h4>
                        <p class="text-[10px] text-slate-400 mt-2 uppercase tracking-widest">UU No. 22 Tahun 2009</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="parameter" class="py-24 bg-slate-50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="text-center mb-16 space-y-4">
                <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight">Inspeksi Menyeluruh</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">Standar pemeriksaan teknis tinggi untuk memastikan kendaraan Anda 100% layak jalan.</p>
                <div class="w-20 h-1.5 bg-emerald-600 mx-auto rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-8 rounded-[2.5rem] glass hover:bg-white hover:shadow-2xl transition-all group border-transparent hover:border-emerald-100">
                    <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-all text-emerald-600 shadow-sm">
                        <i class="fas fa-lightbulb text-xl"></i>
                    </div>
                    <h4 class="font-extrabold text-slate-800 mb-2">Penerangan</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Uji intensitas daya pancar lampu utama dan sinkronisasi lampu isyarat.</p>
                </div>
                <div class="p-8 rounded-[2.5rem] glass hover:bg-white hover:shadow-2xl transition-all group border-transparent hover:border-emerald-100">
                    <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-all text-emerald-600 shadow-sm">
                        <i class="fas fa-gauge-high text-xl"></i>
                    </div>
                    <h4 class="font-extrabold text-slate-800 mb-2">Akurasi</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Kalibrasi speedometer terhadap putaran roda untuk data kecepatan riil.</p>
                </div>
                <div class="p-8 rounded-[2.5rem] glass hover:bg-white hover:shadow-2xl transition-all group border-transparent hover:border-emerald-100">
                    <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-all text-emerald-600 shadow-sm">
                        <i class="fas fa-dharmachakra text-xl"></i>
                    </div>
                    <h4 class="font-extrabold text-slate-800 mb-2">Kemudi</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Pemeriksaan play setir dan side-slip untuk kestabilan manuver.</p>
                </div>
                <div class="p-8 rounded-[2.5rem] glass hover:bg-white hover:shadow-2xl transition-all group border-transparent hover:border-emerald-100">
                    <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-all text-emerald-600 shadow-sm">
                        <i class="fas fa-stop-circle text-xl"></i>
                    </div>
                    <h4 class="font-extrabold text-slate-800 mb-2">Sistem Rem</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Uji efisiensi pengereman total dan keseimbangan distribusi beban rem.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-16 bg-slate-950 text-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="grid md:grid-cols-2 gap-12 items-center border-b border-slate-800 pb-12 mb-12">
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg-emerald-600 p-2 rounded-lg">
                            <i class="fas fa-truck-fast text-white"></i>
                        </div>
                        <span class="font-extrabold text-2xl tracking-tight">KIR<span class="text-emerald-500 italic">Digital</span></span>
                    </div>
                    <p class="text-slate-400 text-sm max-w-sm">Jl. Ir. H. Juanda No. 191, Kota Tasikmalaya, Jawa Barat. Melayani dengan integritas dan teknologi.</p>
                </div>
                <div class="flex md:justify-end gap-6">
                    <a href="#" class="w-12 h-12 rounded-full border border-slate-800 flex items-center justify-center hover:bg-emerald-600 hover:border-emerald-600 transition-all"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="w-12 h-12 rounded-full border border-slate-800 flex items-center justify-center hover:bg-emerald-600 hover:border-emerald-600 transition-all"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="w-12 h-12 rounded-full border border-slate-800 flex items-center justify-center hover:bg-emerald-600 hover:border-emerald-600 transition-all"><i class="fab fa-facebook"></i></a>
                </div>
            </div>
            <div class="text-center space-y-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.5em] text-slate-500">&copy; 2026 KIR DIGITAL SYSTEM</p>
                <p class="text-xs text-slate-600 italic">Muhammad Randika Saputra — Skripsi Informatika Universitas Perjuangan Tasikmalaya</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth reveal on scroll (optional simple implementation)
        const cards = document.querySelectorAll('.glass');
        const observerOptions = { threshold: 0.1 };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        cards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.6s ease-out';
            observer.observe(card);
        });
    </script>
</body>
</html>