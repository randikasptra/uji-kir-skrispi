<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Operator Uji KIR') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h3>
                        <p class="text-gray-600">Anda dapat melakukan proses uji KIR dan input hasil pengujian kendaraan.</p>
                    </div>

                    <div class="grid md:grid-cols-3 gap-6">
                        <!-- Card Proses Uji -->
                        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                            <div class="flex items-center mb-3">
                                <div class="bg-yellow-500 rounded-full p-2 mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Proses Uji KIR</h4>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">Lakukan pengujian kendaraan dan input hasil uji.</p>
                            <a href="#" class="text-yellow-600 text-sm font-medium hover:underline">Mulai Uji →</a>
                        </div>

                        <!-- Card OCR Plat Nomor -->
                        <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                            <div class="flex items-center mb-3">
                                <div class="bg-purple-500 rounded-full p-2 mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">OCR Plat Nomor</h4>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">Identifikasi kendaraan otomatis melalui plat nomor.</p>
                            <a href="#" class="text-purple-600 text-sm font-medium hover:underline">Scan Plat →</a>
                        </div>

                        <!-- Card Riwayat Uji -->
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <div class="flex items-center mb-3">
                                <div class="bg-blue-500 rounded-full p-2 mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Riwayat Uji</h4>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">Lihat seluruh riwayat uji kendaraan.</p>
                            <a href="#" class="text-blue-600 text-sm font-medium hover:underline">Lihat Semua →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>