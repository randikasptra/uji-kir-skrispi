<nav x-data="{ open: false, dropdown: false }" class="bg-gray-900 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            {{-- Logo --}}
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <span class="font-bold text-lg tracking-tight">KIR <span class="text-indigo-400">Admin</span></span>
            </div>

            {{-- Desktop Menu --}}
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('admin.dashboard') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.users.index') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Manajemen User
                </a>
                <a href="{{ route('admin.kendaraan.index') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('admin.kendaraan.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Data Kendaraan
                </a>
                <a href="{{ route('admin.master-pengujian.index') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('admin.master-pengujian.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Master Pengujian
                </a>
                <a href="{{ route('admin.laporan.index') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('admin.laporan.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Laporan
                </a>
            </div>

            {{-- User Dropdown --}}
            <div class="hidden md:block relative" x-data="{ dropdown: false }">
                <button @click="dropdown = !dropdown"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-800 hover:text-white transition">
                    <div class="w-7 h-7 bg-indigo-500 rounded-full flex items-center justify-center text-xs font-bold text-white">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span class="max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                    <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': dropdown }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="dropdown" @click.outside="dropdown = false" x-transition
                    class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-1 z-50 text-gray-700">
                    <div class="px-4 py-2 border-b border-gray-100">
                        <p class="text-xs text-gray-400">Login sebagai</p>
                        <p class="text-sm font-semibold truncate">{{ Auth::user()->name }}</p>
                        <span class="inline-block text-xs bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full mt-0.5">Admin</span>
                    </div>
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
            <button @click="open = !open" class="md:hidden p-2 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition">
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
    <div x-show="open" x-transition class="md:hidden border-t border-gray-800 px-4 py-3 space-y-1">
        <a href="{{ route('admin.dashboard') }}"
            class="block px-4 py-2 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
            Dashboard
        </a>
        <a href="{{ route('admin.users.index') }}"
            class="block px-4 py-2 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
            Manajemen User
        </a>
        <a href="{{ route('admin.kendaraan.index') }}"
            class="block px-4 py-2 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('admin.kendaraan.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
            Data Kendaraan
        </a>
        <a href="{{ route('admin.master-pengujian.index') }}"
            class="block px-4 py-2 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('admin.master-pengujian.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
            Master Pengujian
        </a>
        <a href="{{ route('admin.laporan.index') }}"
            class="block px-4 py-2 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('admin.laporan.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
            Laporan
        </a>
        <div class="border-t border-gray-800 pt-3 mt-2">
            <p class="px-4 text-xs text-gray-500 mb-2">{{ Auth::user()->name }} · Admin</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full text-left px-4 py-2 rounded-lg text-sm text-red-400 hover:bg-gray-800 transition flex items-center gap-2">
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