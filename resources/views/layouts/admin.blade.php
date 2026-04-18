<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin | Sistem Uji KIR' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50">

    <div class="flex min-h-screen">

        {{-- SIDEBAR --}}
        <aside class="w-64 bg-emerald-800 text-white flex flex-col fixed h-full z-20">

            {{-- Logo --}}
            <div class="px-6 py-5 border-b border-emerald-700">
                <div class="flex items-center gap-3">
                    <i class="fas fa-truck-fast text-xl"></i>
                    <span class="font-extrabold text-lg">KIR<span class="italic">Digital</span></span>
                </div>
                <p class="text-emerald-300 text-xs mt-1">Panel Admin</p>
            </div>

            {{-- Nav --}}
            <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">

                {{-- Dashboard --}}
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                   {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
                    <i class="fas fa-chart-pie w-4 text-center"></i>
                    Dashboard
                </a>

                {{-- Pendaftaran --}}
                <a href="{{ route('admin.pendaftaran.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                   {{ request()->routeIs('admin.pendaftaran.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
                    <i class="fas fa-clipboard-list w-4 text-center"></i>
                    Pendaftaran
                    @php
                    $menunggu = \App\Models\Pendaftaran::where('status','menunggu')->count();
                    @endphp
                    @if($menunggu > 0)
                    <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ $menunggu }}
                    </span>
                    @endif
                </a>

                {{-- Kendaraan --}}
                <a href="{{ route('admin.kendaraan.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                   {{ request()->routeIs('admin.kendaraan.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
                    <i class="fas fa-car w-4 text-center"></i>
                    Kendaraan
                </a>

                {{-- Users --}}
                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                   {{ request()->routeIs('admin.users.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
                    <i class="fas fa-users w-4 text-center"></i>
                    Kelola User
                </a>

                {{-- Master Pengujian --}}
                <a href="{{ route('admin.master-pengujian.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                   {{ request()->routeIs('admin.master-pengujian.*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
                    <i class="fas fa-list-check w-4 text-center"></i>
                    Master Pengujian
                </a>

                {{-- Laporan --}}
                <div class="pt-2">
                    <p class="text-emerald-400 text-xs font-semibold uppercase tracking-wider px-3 mb-2">Laporan</p>
                    <a href="{{ route('admin.laporan.harian') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                       {{ request()->routeIs('admin.laporan.harian') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
                        <i class="fas fa-calendar-day w-4 text-center"></i>
                        Laporan Harian
                    </a>
                    <a href="{{ route('admin.laporan.bulanan') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition mt-1
                       {{ request()->routeIs('admin.laporan.bulanan') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
                        <i class="fas fa-calendar-alt w-4 text-center"></i>
                        Laporan Bulanan
                    </a>
                </div>

            </nav>

            {{-- User info + logout --}}
            <div class="px-4 py-4 border-t border-emerald-700">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 rounded-full bg-emerald-600 flex items-center justify-center">
                        <i class="fas fa-user-shield text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-emerald-300">Admin</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-2 px-3 py-2 text-sm text-emerald-200 hover:bg-emerald-700 rounded-xl transition">
                        <i class="fas fa-sign-out-alt w-4 text-center"></i>
                        Logout
                    </button>
                </form>
            </div>

        </aside>

        {{-- MAIN CONTENT --}}
        <div class="flex-1 ml-64 flex flex-col min-h-screen">

            {{-- Topbar --}}
            <header class="bg-white border-b border-slate-200 px-6 py-4 sticky top-0 z-10">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="font-bold text-slate-800 text-lg">
                            @yield('page-title', 'Dashboard')
                        </h1>
                        <p class="text-slate-400 text-xs mt-0.5">
                            @yield('page-subtitle', 'Selamat datang kembali')
                        </p>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-slate-500">
                        <i class="fas fa-calendar-alt text-emerald-500"></i>
                        {{ now()->format('d F Y') }}
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 p-6">
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="bg-white border-t border-slate-100 px-6 py-3 text-center text-xs text-slate-400">
                Sistem Uji KIR Digital — Dinas Perhubungan Kota Tasikmalaya &copy; {{ date('Y') }}
            </footer>

        </div>
    </div>

</body>

</html>