<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sistem Uji KIR') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-100">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-4xl flex rounded-2xl shadow-lg overflow-hidden bg-white">

            {{-- KIRI: Branding --}}
            <div class="hidden md:flex w-5/12 bg-emerald-600 flex-col items-center justify-center p-10 gap-6">
                <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center">
                    <svg class="w-8 h-8 fill-white" viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                </div>
                <div class="text-center">
                    <h1 class="text-white text-2xl font-semibold">Sistem Uji KIR</h1>
                    <p class="text-emerald-100 text-sm mt-2 leading-relaxed">
                        Dinas Perhubungan Kota Tasikmalaya<br>Layanan uji kelayakan kendaraan digital
                    </p>
                </div>
                <div class="flex flex-wrap justify-center gap-2 mt-2">
                    <span class="text-xs text-white border border-white/30 bg-white/10 px-3 py-1 rounded-full">Pendaftaran Online</span>
                    <span class="text-xs text-white border border-white/30 bg-white/10 px-3 py-1 rounded-full">OCR Plat Nomor</span>
                    <span class="text-xs text-white border border-white/30 bg-white/10 px-3 py-1 rounded-full">Riwayat Uji</span>
                </div>
            </div>

            {{-- KANAN: Form --}}
            <div class="w-full md:w-7/12 p-8 flex flex-col justify-center">
                {{ $slot }}
            </div>

        </div>
    </div>
</body>
</html>