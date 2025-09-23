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
                {{-- Beranda (Visible to All) --}}
                <a href="{{ route('dashboard') }}"
                   class="nav-item relative px-4 py-2 text-sm font-medium
                   {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900' }} transition-all duration-300"
                   data-tab="Beranda">
                    Beranda
                    @if (request()->routeIs('dashboard'))
                        <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-600 to-blue-700 rounded-full"></div>
                    @endif
                </a>

                {{-- Links for Authenticated Users Only --}}
                @auth
                    {{-- Deteksi --}}
                    <a href="{{ route('deteksi') }}"
                       class="nav-item relative px-4 py-2 text-sm font-medium
                       {{ request()->routeIs('deteksi') ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900' }} transition-all duration-300"
                       data-tab="Deteksi">
                        Deteksi
                        @if (request()->routeIs('deteksi'))
                            <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-600 to-blue-700 rounded-full"></div>
                        @endif
                    </a>

                    {{-- Riwayat --}}
                    <a href="{{ route('riwayat') }}"
                       class="nav-item relative px-4 py-2 text-sm font-medium
                       {{ request()->routeIs('riwayat') ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900' }} transition-all duration-300"
                       data-tab="Riwayat">
                        Riwayat
                        @if (request()->routeIs('riwayat'))
                            <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-600 to-blue-700 rounded-full"></div>
                        @endif
                    </a>
                @endauth

                {{-- Tips (Visible to All) --}}
                <a href="{{ route('tips') }}"
                   class="nav-item relative px-4 py-2 text-sm font-medium
                   {{ request()->routeIs('tips') ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900' }} transition-all duration-300"
                   data-tab="Tips">
                    Tips
                    @if (request()->routeIs('tips'))
                        <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-600 to-blue-700 rounded-full"></div>
                    @endif
                </a>
            </nav>

            <!-- User Dropdown -->
            <div class="relative">
                @auth
                    <!-- Authenticated User Dropdown -->
                    <button id="userDropdown" class="glass px-4 py-2 hover:bg-white/20 transition-all duration-300 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-700 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <span class="font-medium text-sm">
                                {{ Auth::user()->name }}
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
                @else
                    <!-- Guest User Dropdown -->
                     <button id="userDropdown" class="glass px-4 py-2 hover:bg-white/20 transition-all duration-300 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-700 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <span class="font-medium text-sm">
                                Guest
                            </span>
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </button>

                    <div id="dropdownMenu" class="dropdown absolute right-0 mt-2 w-48 glass-strong rounded-lg shadow-lg hidden">
                        <a href="{{ route('login') }}" class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-white/10 transition-colors rounded-lg">
                             <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-white/10 transition-colors rounded-lg">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                                Register
                            </a>
                        @endif
                    </div>
                @endauth
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const userDropdownButton = document.getElementById('userDropdown');
            const dropdownMenu = document.getElementById('dropdownMenu');

            if (userDropdownButton && dropdownMenu) {
                userDropdownButton.addEventListener('click', () => {
                    dropdownMenu.classList.toggle('hidden');
                });

                document.addEventListener('click', (event) => {
                    if (!userDropdownButton.contains(event.target) && !dropdownMenu.contains(event.target)) {
                        dropdownMenu.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</header>

