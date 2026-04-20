<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Operator | Sistem Uji KIR' }}</title>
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
        <aside class="w-64 bg-blue-900 text-white flex flex-col fixed h-full z-20">

            {{-- Logo --}}
            <div class="px-6 py-5 border-b border-blue-800">
                <div class="flex items-center gap-3">
                    <i class="fas fa-truck-fast text-xl"></i>
                    <span class="font-extrabold text-lg">KIR<span class="italic">Digital</span></span>
                </div>
                <p class="text-blue-300 text-xs mt-1">Panel Operator</p>
            </div>

            {{-- Nav --}}
            <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">

                <a href="{{ route('operator.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                   {{ request()->routeIs('operator.dashboard') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-800' }}">
                    <i class="fas fa-chart-pie w-4 text-center"></i>
                    Dashboard
                </a>

                <a href="{{ route('operator.antrian') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                   {{ request()->routeIs('operator.antrian') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-800' }}">
                    <i class="fas fa-list-ol w-4 text-center"></i>
                    Antrian Uji
                    @php
                    $antrianCount = \App\Models\Pendaftaran::where('status','disetujui')->count();
                    @endphp
                    @if($antrianCount > 0)
                    <span class="ml-auto bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ $antrianCount }}
                    </span>
                    @endif
                </a>

                <a href="{{ route('operator.laporan') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                   {{ request()->routeIs('operator.laporan') ? 'bg-blue-700 text-white' : 'text-blue-100 hover:bg-blue-800' }}">
                    <i class="fas fa-history w-4 text-center"></i>
                    Riwayat Uji
                </a>

            </nav>

            {{-- User info + logout --}}
            <div class="px-4 py-4 border-t border-blue-800">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 rounded-full bg-blue-700 flex items-center justify-center">
                        <i class="fas fa-user-cog text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-blue-300">Operator</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-2 px-3 py-2 text-sm text-blue-200 hover:bg-blue-800 rounded-xl transition">
                        <i class="fas fa-sign-out-alt w-4 text-center"></i>
                        Logout
                    </button>
                </form>
            </div>

        </aside>

        {{-- MAIN --}}
        <div class="flex-1 ml-64 flex flex-col min-h-screen">

            <header class="bg-white border-b border-slate-200 px-6 py-4 sticky top-0 z-10">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="font-bold text-slate-800 text-lg">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-slate-400 text-xs mt-0.5">@yield('page-subtitle', '')</p>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-slate-500">
                        <i class="fas fa-calendar-alt text-blue-500"></i>
                        {{ now()->format('d F Y') }}
                    </div>
                </div>
            </header>

            <main class="flex-1 p-6">
                @yield('content')
            </main>

            <footer class="bg-white border-t border-slate-100 px-6 py-3 text-center text-xs text-slate-400">
                Sistem Uji KIR Digital — Dinas Perhubungan Kota Tasikmalaya &copy; {{ date('Y') }}
            </footer>

        </div>
    </div>

</body>

</html>