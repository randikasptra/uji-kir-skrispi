<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            {{-- Logo --}}
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                </div>
                <span class="font-bold text-lg tracking-tight text-gray-800">Uji <span class="text-green-600">KIR</span></span>
            </div>

            {{-- Desktop Menu --}}
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('user.dashboard') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('user.dashboard') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    Dashboard
                </a>
                <a href="{{ route('user.kendaraan.index') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('user.kendaraan.*') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    Kendaraan Saya
                </a>
                <a href="{{ route('user.pendaftaran.index') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('user.pendaftaran.*') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    Pendaftaran Uji
                </a>
                <a href="{{ route('user.riwayat.index') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('user.riwayat.*') ? 'bg-green-50 text-green-700 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    Riwayat Uji
                </a>
            </div>

            {{-- User Dropdown --}}
            <div class="hidden md:block relative" x-data="{ dropdown: false }">
                <button @click="dropdown = !dropdown"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100 transition">
                    <div class="w-7 h-7 bg-green-600 rounded-full flex items-center justify-center text-xs font-bold text-white">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span class="max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                    <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': dropdown }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="dropdown" @click.outside="dropdown = false" x-transition
                    class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-1 z-50">
                    <div class="px-4 py-2 border-b border-gray-100">
                        <p class="text-xs text-gray-400">Login sebagai</p>
                        <p class="text-sm font-semibold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                        <span class="inline-block text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full mt-0.5">Pemilik Kendaraan</span>
                    </div>
                    <a href="{{ route('profile.edit') }}"
                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Edit Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            {{-- Mobile Hamburger --}}
            <button @click="open = !open" class="md:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 transition">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="open" x-transition class="md:hidden border-t border-gray-100 px-4 py-3 space-y-1 bg-white">
        <a href="{{ route('user.dashboard') }}"
            class="block px-4 py-2 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('user.dashboard') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-100' }}">
            Dashboard
        </a>
        <a href="{{ route('user.kendaraan.index') }}"
            class="block px-4 py-2 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('user.kendaraan.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-100' }}">
            Kendaraan Saya
        </a>
        <a href="{{ route('user.pendaftaran.index') }}"
            class="block px-4 py-2 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('user.pendaftaran.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-100' }}">
            Pendaftaran Uji
        </a>
        <a href="{{ route('user.riwayat.index') }}"
            class="block px-4 py-2 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('user.riwayat.*') ? 'bg-green-50 text-green-700' : 'text-gray-600 hover:bg-gray-100' }}">
            Riwayat Uji
        </a>
        <div class="border-t border-gray-100 pt-3 mt-2 space-y-1">
            <p class="px-4 text-xs text-gray-400 mb-1">{{ Auth::user()->name }}</p>
            <a href="{{ route('profile.edit') }}"
                class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100 transition">
                Edit Profil
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full text-left px-4 py-2 rounded-lg text-sm text-red-600 hover:bg-red-50 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>