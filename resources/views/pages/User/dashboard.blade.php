<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pemilik Kendaraan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h3>
                        <p class="text-gray-600">Anda dapat melakukan pendaftaran uji KIR dan melihat riwayat pengujian kendaraan Anda.</p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Card Pendaftaran Uji -->
                        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                            <div class="flex items-center mb-3">
                                <div class="bg-green-500 rounded-full p-2 mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Pendaftaran Uji KIR</h4>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">Daftarkan kendaraan Anda untuk uji KIR secara online.</p>
                            <a href="#" class="text-green-600 text-sm font-medium hover:underline">Daftar Sekarang →</a>
                        </div>

                        <!-- Card Riwayat Uji -->
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <div class="flex items-center mb-3">
                                <div class="bg-blue-500 rounded-full p-2 mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Riwayat Uji</h4>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">Lihat riwayat uji KIR kendaraan Anda.</p>
                            <a href="#" class="text-blue-600 text-sm font-medium hover:underline">Lihat Riwayat →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>