<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Dashboard - Uji KIR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    
    <!-- Navbar Operator -->
    <nav class="bg-green-700 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-clipboard-list text-2xl"></i>
                    <div>
                        <h1 class="font-bold text-lg">Uji KIR Digital</h1>
                        <p class="text-xs opacity-80">Operator Panel</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <span class="text-sm">
                        <i class="fas fa-user mr-1"></i> {{ Auth::user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-600 px-3 py-1 rounded text-sm hover:bg-red-700">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar + Content -->
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md min-h-screen">
            <nav class="mt-5">
                <a href="{{ route('operator.dashboard') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-green-50 hover:text-green-700 transition {{ request()->routeIs('operator.dashboard') ? 'bg-green-50 text-green-700 border-r-4 border-green-700' : '' }}">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span class="mx-3">Dashboard</span>
                </a>
                <a href="{{ route('operator.antrian') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-green-50 hover:text-green-700 transition {{ request()->routeIs('operator.antrian') ? 'bg-green-50 text-green-700 border-r-4 border-green-700' : '' }}">
                    <i class="fas fa-users w-5"></i>
                    <span class="mx-3">Antrian Uji</span>
                </a>
                <a href="{{ route('operator.uji.scan') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-green-50 hover:text-green-700 transition {{ request()->routeIs('operator.uji.scan') ? 'bg-green-50 text-green-700 border-r-4 border-green-700' : '' }}">
                    <i class="fas fa-camera w-5"></i>
                    <span class="mx-3">Scan OCR</span>
                </a>
                <a href="{{ route('operator.laporan') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-green-50 hover:text-green-700 transition {{ request()->routeIs('operator.laporan') ? 'bg-green-50 text-green-700 border-r-4 border-green-700' : '' }}">
                    <i class="fas fa-chart-line w-5"></i>
                    <span class="mx-3">Laporan</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4 rounded">
                    {{ session('warning') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>