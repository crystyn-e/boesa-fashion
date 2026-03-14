<nav x-data="{ open: false }" class="fixed w-full top-0 z-50 transition-all duration-300 bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-200/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-pink-500 shadow-lg group-hover:rotate-6 transition-transform"></div>
                    <div class="flex flex-col">
                        <span class="text-xl font-black bg-gradient-to-r from-amber-600 to-pink-600 bg-clip-text text-transparent">
                            Boesa
                        </span>
                        <span class="text-[10px] font-bold text-gray-500 tracking-widest uppercase -mt-1">Studio</span>
                    </div>
                </a>
            </div>

            <!-- Navigation Links - TAMPIL SEMUA -->
            <div class="hidden md:flex items-center space-x-6">
                <a href="{{ route('home') }}" 
                   class="text-sm font-semibold transition-all duration-200 px-3 py-2 rounded-lg
                   {{ request()->routeIs('home') ? 'bg-amber-50 text-amber-600' : 'text-gray-700 hover:text-amber-600 hover:bg-amber-50' }}">
                    Beranda
                </a>
                
                <a href="{{ route('katalog') }}" 
                   class="text-sm font-semibold transition-all duration-200 px-3 py-2 rounded-lg
                   {{ request()->routeIs('katalog') ? 'bg-amber-50 text-amber-600' : 'text-gray-700 hover:text-amber-600 hover:bg-amber-50' }}">
                    Katalog
                </a>
                
                <a href="{{ route('tentang') }}" 
                   class="text-sm font-semibold transition-all duration-200 px-3 py-2 rounded-lg
                   {{ request()->routeIs('tentang') ? 'bg-amber-50 text-amber-600' : 'text-gray-700 hover:text-amber-600 hover:bg-amber-50' }}">
                    Tentang
                </a>
                
                <a href="{{ route('cara-sewa') }}" 
                   class="text-sm font-semibold transition-all duration-200 px-3 py-2 rounded-lg
                   {{ request()->routeIs('cara-sewa') ? 'bg-amber-50 text-amber-600' : 'text-gray-700 hover:text-amber-600 hover:bg-amber-50' }}">
                    Cara Sewa
                </a>
                
                <a href="{{ route('kontak') }}" 
                   class="text-sm font-semibold transition-all duration-200 px-3 py-2 rounded-lg
                   {{ request()->routeIs('kontak') ? 'bg-amber-50 text-amber-600' : 'text-gray-700 hover:text-amber-600 hover:bg-amber-50' }}">
                    Kontak
                </a>
            </div>

            <!-- Auth Links -->
            <div class="hidden md:flex items-center space-x-4">
                @auth
                    <div class="relative" x-data="{ dropdownOpen: false }">
                        <button @click="dropdownOpen = !dropdownOpen" 
                                class="flex items-center space-x-2 text-gray-700 hover:text-amber-600 transition-colors">
                            <span>{{ Auth::user()->nama_lengkap }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        
                        <div x-show="dropdownOpen" @click.away="dropdownOpen = false" 
                             class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-2xl py-2 border border-gray-100 z-50">
                            @if(Auth::user()->peran === 'pemilik')
                                <a href="{{ route('admin.staff.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-amber-50 hover:text-amber-600">Kelola Staff</a>
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-amber-50 hover:text-amber-600">Dashboard Admin</a>
                            @elseif(Auth::user()->peran === 'karyawan')
                                <a href="{{ route('staff.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-amber-50 hover:text-amber-600">Dashboard Staff</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-amber-50">Logout</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" 
                       class="text-sm font-semibold text-gray-700 hover:text-amber-600 transition-colors px-4 py-2">
                        Login
                    </a>
                    <!-- TOMBOL REGISTER DIHAPUS -->
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center">
                <button @click="open = !open" class="p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="md:hidden bg-white/90 backdrop-blur-lg border-t border-gray-100">
        <div class="px-4 pt-2 pb-6 space-y-1">
            <a href="{{ route('home') }}" class="block px-4 py-3 text-gray-700 hover:bg-amber-50 hover:text-amber-600 rounded-lg">Beranda</a>
            <a href="{{ route('katalog') }}" class="block px-4 py-3 text-gray-700 hover:bg-amber-50 hover:text-amber-600 rounded-lg">Katalog</a>
            <a href="{{ route('tentang') }}" class="block px-4 py-3 text-gray-700 hover:bg-amber-50 hover:text-amber-600 rounded-lg">Tentang</a>
            <a href="{{ route('cara-sewa') }}" class="block px-4 py-3 text-gray-700 hover:bg-amber-50 hover:text-amber-600 rounded-lg">Cara Sewa</a>
            <a href="{{ route('kontak') }}" class="block px-4 py-3 text-gray-700 hover:bg-amber-50 hover:text-amber-600 rounded-lg">Kontak</a>
            
            @auth
                <div class="border-t border-gray-200 my-4 pt-4">
                    <div class="px-4 py-2 text-gray-600">{{ Auth::user()->nama_lengkap }}</div>
                    @if(Auth::user()->peran === 'pemilik')
                        <a href="{{ route('admin.staff.index') }}" class="block px-4 py-3 text-gray-700 hover:bg-amber-50 hover:text-amber-600 rounded-lg">Kelola Staff</a>
                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 text-gray-700 hover:bg-amber-50 hover:text-amber-600 rounded-lg">Dashboard Admin</a>
                    @elseif(Auth::user()->peran === 'karyawan')
                        <a href="{{ route('staff.dashboard') }}" class="block px-4 py-3 text-gray-700 hover:bg-amber-50 hover:text-amber-600 rounded-lg">Dashboard Staff</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-3 text-red-600 hover:bg-amber-50 rounded-lg">Logout</button>
                    </form>
                </div>
            @else
                <div class="border-t border-gray-200 my-4 pt-4">
                    <a href="{{ route('login') }}" class="block px-4 py-3 text-center text-gray-700 border border-gray-200 rounded-lg hover:bg-amber-50 hover:text-amber-600">Login</a>
                </div>
            @endauth
        </div>
    </div>
</nav>