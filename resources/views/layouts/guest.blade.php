<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sistem Uji KIR') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        /* Custom scrollbar untuk modern look */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>
<body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-blue-50 via-white to-indigo-50">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-5xl flex flex-col md:flex-row rounded-3xl shadow-2xl overflow-hidden bg-white transform transition-all duration-300 hover:shadow-3xl">
            
            {{-- KIRI: Branding Area --}}
            <div class="hidden md:flex md:w-5/12 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-700 flex-col items-center justify-center p-10 gap-6 relative overflow-hidden">
                <!-- Background Pattern -->
                <div class="absolute inset-0 opacity-10">
                    <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M0,0 L100,0 L100,100 L0,100 Z" fill="none" stroke="white" stroke-width="0.5"/>
                        <circle cx="20" cy="20" r="2" fill="white"/>
                        <circle cx="80" cy="30" r="2" fill="white"/>
                        <circle cx="40" cy="70" r="2" fill="white"/>
                        <circle cx="70" cy="85" r="2" fill="white"/>
                    </svg>
                </div>
                
                <!-- Icon -->
                <div class="relative z-10 w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center shadow-lg transform transition-all duration-300 hover:scale-110 hover:rotate-3">
                    <svg class="w-10 h-10 fill-white" viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                </div>
                
                <!-- Title -->
                <div class="relative z-10 text-center">
                    <h1 class="text-white text-3xl font-bold mb-2">Sistem Uji KIR</h1>
                    <div class="h-1 w-20 bg-white/50 mx-auto rounded-full mb-4"></div>
                    <p class="text-blue-100 text-sm leading-relaxed">
                        Dinas Perhubungan<br>
                        <span class="font-semibold">Kota Tasikmalaya</span>
                    </p>
                </div>
                
                <!-- Feature Tags -->
                <div class="relative z-10 flex flex-wrap justify-center gap-2 mt-4">
                    <span class="text-xs text-white border border-white/30 bg-white/10 backdrop-blur-sm px-3 py-1.5 rounded-full hover:bg-white/20 transition-all duration-200 cursor-default">
                        📋 Pendaftaran Online
                    </span>
                    <span class="text-xs text-white border border-white/30 bg-white/10 backdrop-blur-sm px-3 py-1.5 rounded-full hover:bg-white/20 transition-all duration-200 cursor-default">
                        🔍 OCR Plat Nomor
                    </span>
                    <span class="text-xs text-white border border-white/30 bg-white/10 backdrop-blur-sm px-3 py-1.5 rounded-full hover:bg-white/20 transition-all duration-200 cursor-default">
                        📊 Riwayat Uji
                    </span>
                </div>
                
                <!-- Decorative Element -->
                <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-black/20 to-transparent"></div>
            </div>

            {{-- KANAN: Form Area --}}
            <div class="w-full md:w-7/12 p-8 lg:p-10 bg-white">
                {{ $slot }}
            </div>

        </div>
    </div>
</body>
</html>