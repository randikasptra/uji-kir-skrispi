<nav x-data="{ open: false }" class="bg-emerald-800 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            {{-- Logo --}}
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-emerald-500 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <span class="font-bold text-lg tracking-tight">KIR <span class="text-emerald-300">Operator</span></span>
            </div>

            {{-- Desktop Menu --}}
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('operator.dashboard') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('operator.dashboard') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700 hover:text-white' }}">
                    Dashboard
                </a>
                <a href="{{ route('operator.scan') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-1.5
                    {{ request()->routeIs('operator.scan*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700 hover:text-white' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Scan Plat
                </a>
                <a href="{{ route('operator.antrian') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('operator.antrian*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700 hover:text-white' }}">
                    Antrian
                </a>
                <a href="{{ route('operator.laporan') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition
                    {{ request()->routeIs('operator.laporan*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700 hover:text-white' }}">
                    Laporan
                </a>
            </div>

            {{-- User Dropdown --}}
            <div class="hidden md:block relative" x-data="{ dropdown: false }">
                <button @click="dropdown = !dropdown"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-emerald-100 hover:bg-emerald-700 hover:text-white transition">
                    <div class="w-7 h-7 bg-emerald-500 rounded-full flex items-center justify-center text-xs font-bold text-white">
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
                        <span class="inline-block text-xs bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full mt-0.5">Operator</span>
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
            <button @click="open = !open" class="md:hidden p-2 rounded-lg text-emerald-200 hover:bg-emerald-700 transition">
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
    <div x-show="open" x-transition class="md:hidden border-t border-emerald-700 px-4 py-3 space-y-1">
        <a href="{{ route('operator.dashboard') }}"
            class="block px-4 py-2 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('operator.dashboard') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
            Dashboard
        </a>
        <a href="{{ route('operator.scan') }}"
            class="block px-4 py-2 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('operator.scan*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
            Scan Plat
        </a>
        <a href="{{ route('operator.antrian') }}"
            class="block px-4 py-2 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('operator.antrian*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
            Antrian
        </a>
        <a href="{{ route('operator.laporan') }}"
            class="block px-4 py-2 rounded-lg text-sm font-medium transition
            {{ request()->routeIs('operator.laporan*') ? 'bg-emerald-600 text-white' : 'text-emerald-100 hover:bg-emerald-700' }}">
            Laporan
        </a>
        <div class="border-t border-emerald-700 pt-3 mt-2">
            <p class="px-4 text-xs text-emerald-300 mb-2">{{ Auth::user()->name }} · Operator</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full text-left px-4 py-2 rounded-lg text-sm text-red-300 hover:bg-emerald-700 transition flex items-center gap-2">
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