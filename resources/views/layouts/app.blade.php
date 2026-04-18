<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sistem Uji KIR | Dishub Tasikmalaya' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50">

    <!-- Navbar -->
    <nav class="bg-emerald-600 text-white px-6 py-4 shadow-lg">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <i class="fas fa-truck-fast text-2xl"></i>
                <span class="font-extrabold text-xl">KIR<span class="italic">Digital</span></span>
                <span class="text-xs bg-emerald-500 px-2 py-1 rounded-lg ml-2">Tasikmalaya</span>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm hidden md:block">{{ auth()->user()->name ?? 'User' }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 px-4 py-2 rounded-xl text-sm transition-all flex items-center gap-2">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 mt-8">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-slate-500">
            <p>Sistem Uji KIR Digital - Dinas Perhubungan Kota Tasikmalaya</p>
            <p class="text-xs mt-1">&copy; {{ date('Y') }} Muhammad Randika Saputra</p>
        </div>
    </footer>

</body>
</html>