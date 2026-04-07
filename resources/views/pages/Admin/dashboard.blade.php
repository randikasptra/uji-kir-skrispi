<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin Dinas Perhubungan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Selamat Datang, Admin {{ Auth::user()->name }}!</h3>
                        <p class="text-gray-600">Anda memiliki akses penuh untuk mengelola seluruh data sistem uji KIR.</p>
                    </div>

                    <div class="grid md:grid-cols-4 gap-6">
                        <!-- Card Kelola User -->
                        <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                            <div class="flex items-center mb-3">
                                <div class="bg-red-500 rounded-full p-2 mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Kelola User</h4>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">Kelola data admin, operator, dan pemilik kendaraan.</p>
                            <a href="#" class="text-red-600 text-sm font-medium hover:underline">Kelola →</a>
                        </div>

                        <!-- Card Kelola Kendaraan -->
                        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                            <div class="flex items-center mb-3">
                                <div class="bg-green-500 rounded-full p-2 mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Kelola Kendaraan</h4>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">Kelola data kendaraan yang terdaftar.</p>
                            <a href="#" class="text-green-600 text-sm font-medium hover:underline">Kelola →</a>
                        </div>

                        <!-- Card Parameter Uji -->
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <div class="flex items-center mb-3">
                                <div class="bg-blue-500 rounded-full p-2 mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Parameter Uji</h4>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">Kelola standar dan batas minimum parameter uji KIR.</p>
                            <a href="#" class="text-blue-600 text-sm font-medium hover:underline">Kelola →</a>
                        </div>

                        <!-- Card Laporan -->
                        <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                            <div class="flex items-center mb-3">
                                <div class="bg-yellow-500 rounded-full p-2 mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Laporan</h4>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">Lihat dan export laporan hasil uji KIR.</p>
                            <a href="#" class="text-yellow-600 text-sm font-medium hover:underline">Lihat Laporan →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>