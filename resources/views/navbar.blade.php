<header class="sticky top-0 z-50 glass-strong border-b border-white/10">
    <div class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl flex items-center justify-center">
                    <span class="text-white font-bold text-lg">S</span>
                </div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-700 bg-clip-text text-transparent">
                    Skinalyze
                </h1>
            </div>

            <!-- Navigation -->
            <nav class="hidden md:flex items-center space-x-8">
            <a href="#" class="nav-item relative px-4 py-2 text-sm font-medium text-blue-600 transition-all duration-300" data-tab="Beranda">
                Beranda
                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-600 to-blue-700 rounded-full"></div>
            </a>

            <a href="{{ route('deteksi') }}" class="nav-item relative px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition-all duration-300" data-tab="Deteksi">
                Deteksi
            </a>

            <a href="{{ route('riwayat') }}" class="nav-item relative px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition-all duration-300" data-tab="Riwayat">
                Riwayat
            </a>

            <a href="{{ route('tips') }}" class="nav-item relative px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition-all duration-300" data-tab="Tips">
                Tips
            </a>
        </nav>

            <!-- User Dropdown -->
            <div class="relative">
                <button id="userDropdown" class="glass px-4 py-2 hover:bg-white/20 transition-all duration-300 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-700 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <!-- Ambil nama user dari Auth -->
                        <span class="font-medium text-sm">
                            {{ Auth::user()->name ?? 'Guest' }}
                        </span>
                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </button>

                <!-- Dropdown Menu -->
                <div id="dropdownMenu" class="dropdown absolute right-0 mt-2 w-48 glass-strong rounded-lg shadow-lg hidden">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-white/10 transition-colors rounded-lg">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
