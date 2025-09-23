<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skinalyze - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        secondary: '#6b7280',
                        accent: '#3b82f6',
                        background: '#f1f5f9',
                        foreground: '#1f2937',
                        muted: '#6b7280',
                        card: 'rgba(255, 255, 255, 0.7)',
                        border: '#e5e7eb'
                    },
                    backdropBlur: {
                        'xl': '20px',
                        '2xl': '40px'
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'glow': 'glow 2s ease-in-out infinite',
                        'fade-in': 'fadeIn 1s ease-out',
                        'slide-up': 'slideUp 0.8s ease-out'
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        @keyframes glow {
            0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.3); }
            50% { box-shadow: 0 0 30px rgba(59, 130, 246, 0.5); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .glass {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .glass-strong {
            backdrop-filter: blur(40px);
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .text-balance {
            text-wrap: balance;
        }

        .text-pretty {
            text-wrap: pretty;
        }

        .feature-card {
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.2);
        }

        .dropdown.show {
            display: block;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-sky-50">
    <!-- Animated background elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-gradient-to-r from-blue-500/20 to-sky-600/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-gradient-to-r from-cyan-400/20 to-blue-400/20 rounded-full blur-3xl animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 right-1/3 w-64 h-64 bg-gradient-to-r from-sky-400/20 to-blue-500/20 rounded-full blur-3xl animate-float" style="animation-delay: 4s;"></div>
    </div>

    <!-- Navigation Bar -->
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

                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center space-x-8">
                    {{-- Beranda (Visible to All) --}}
                    <a href="{{ route('dashboard') }}" class="nav-item relative px-4 py-2 text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900' }} transition-all duration-300">
                        Beranda
                        @if (request()->routeIs('dashboard'))
                            <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-600 to-blue-700 rounded-full"></div>
                        @endif
                    </a>

                    {{-- Links for Authenticated Users Only --}}
                    @auth
                        <a href="{{ route('deteksi') }}" class="nav-item relative px-4 py-2 text-sm font-medium {{ request()->routeIs('deteksi') ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900' }} transition-all duration-300">
                            Deteksi
                            @if (request()->routeIs('deteksi'))
                                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-600 to-blue-700 rounded-full"></div>
                            @endif
                        </a>
                        <a href="{{ route('riwayat') }}" class="nav-item relative px-4 py-2 text-sm font-medium {{ request()->routeIs('riwayat') ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900' }} transition-all duration-300">
                            Riwayat
                            @if (request()->routeIs('riwayat'))
                                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-600 to-blue-700 rounded-full"></div>
                            @endif
                        </a>
                    @endauth

                    {{-- Tips (Visible to All) --}}
                    <a href="{{ route('tips') }}" class="nav-item relative px-4 py-2 text-sm font-medium {{ request()->routeIs('tips') ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900' }} transition-all duration-300">
                        Tips
                        @if (request()->routeIs('tips'))
                            <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-600 to-blue-700 rounded-full"></div>
                        @endif
                    </a>
                </nav>

                <!-- User Dropdown -->
                <div class="relative">
                    @auth
                        <!-- Authenticated User -->
                        <button id="userDropdown" class="glass px-4 py-2 hover:bg-white/20 transition-all duration-300 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-700 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <span class="font-medium text-sm">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </button>
                        <div id="dropdownMenu" class="dropdown absolute right-0 mt-2 w-48 glass-strong rounded-lg shadow-lg hidden">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-white/10 transition-colors rounded-lg">
                                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- Guest User -->
                        <button id="userDropdown" class="glass px-4 py-2 hover:bg-white/20 transition-all duration-300 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-700 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <span class="font-medium text-sm">Guest</span>
                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </button>
                        <div id="dropdownMenu" class="dropdown absolute right-0 mt-2 w-48 glass-strong rounded-lg shadow-lg hidden">
                            <a href="{{ route('login') }}" class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-white/10 transition-colors rounded-lg">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-white/10 transition-colors rounded-lg">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                                Register
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="relative z-10 container mx-auto px-6 py-12">
        <!-- Hero Section -->
        <div class="text-center mb-16 animate-fade-in">
            <h1 class="text-4xl md:text-6xl font-bold text-gray-900 mb-6 text-balance">
                ANALISIS KULIT
                <span class="bg-gradient-to-r from-blue-600 to-sky-600 bg-clip-text text-transparent">CERDAS</span>
            </h1>
            <p class="text-xl text-gray-600 text-pretty max-w-3xl mx-auto leading-relaxed">
                Teknologi AI terdepan untuk mendeteksi kondisi kulit Anda dengan akurasi tinggi. Dapatkan analisis
                profesional dalam hitungan detik.
            </p>
        </div>

        <!-- Features Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            <!-- Feature Card 1: Deteksi -->
            <div class="feature-card glass rounded-2xl p-8 group animate-slide-up">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl flex items-center justify-center mb-6 group-hover:animate-glow">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Deteksi Penyakit Kulit</h3>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Upload foto kulit Anda dan dapatkan analisis dalam hitungan detik.
                </p>
                <p class="text-sm text-gray-500 mb-6 leading-relaxed">
                    Sistem AI kami dapat mendeteksi berbagai jenis penyakit kulit dengan tingkat akurasi tinggi menggunakan teknologi deep learning terbaru.
                </p>
                {{-- Conditional Link for Deteksi --}}
                <a href="@auth{{ route('deteksi') }}@else{{ route('login') }}@endauth"
                   class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition-colors">
                    Mulai Deteksi
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            <!-- Feature Card 2: Riwayat -->
            <div class="feature-card glass rounded-2xl p-8 group animate-slide-up">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center mb-6 group-hover:animate-glow">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Riwayat Pemeriksaan</h3>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Simpan dan lihat riwayat pemeriksaan kulit Anda setiap saat.
                </p>
                <p class="text-sm text-gray-500 mb-6 leading-relaxed">
                    Lacak perkembangan kondisi kulit Anda dari waktu ke waktu untuk memantau efektivitas perawatan dan konsultasi dengan dokter.
                </p>
                {{-- Conditional Link for Riwayat --}}
                <a href="@auth{{ route('riwayat') }}@else{{ route('login') }}@endauth" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition-colors">
                    Lihat Riwayat
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            <!-- Feature Card 3: Tips -->
            <div class="feature-card glass rounded-2xl p-8 group animate-slide-up">
                <div class="w-16 h-16 bg-gradient-to-br from-sky-500 to-blue-500 rounded-2xl flex items-center justify-center mb-6 group-hover:animate-glow">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Tips Perawatan Kulit</h3>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Dapatkan rekomendasi perawatan kulit sesuai dengan kondisi Anda.
                </p>
                <p class="text-sm text-gray-500 mb-6 leading-relaxed">
                    Kami menyediakan tips dan panduan perawatan yang disesuaikan dengan jenis kulit dan kondisi kesehatan berdasarkan hasil analisis AI.
                </p>
                <a href="{{ route('tips') }}" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition-colors">
                    Lihat Tips
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Why Section -->
        <div class="glass rounded-3xl p-12 text-center animate-slide-up" style="animation-delay: 600ms;">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 text-balance">
                Keunggulan
                <span class="bg-gradient-to-r from-blue-600 to-sky-600 bg-clip-text text-transparent">Skinalyze?</span>
            </h2>
            <div class="grid md:grid-cols-3 gap-8 mt-12">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Cepat & Akurat</h3>
                    <p class="text-gray-600 text-sm">Analisis dalam hitungan detik dengan akurasi tinggi</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Aman & Terpercaya</h3>
                    <p class="text-gray-600 text-sm">Data Anda aman dengan enkripsi tingkat medis</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-sky-500 to-blue-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Panduan Lengkap</h3>
                    <p class="text-gray-600 text-sm">Tips perawatan yang disesuaikan dengan kondisi Anda</p>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Stagger animation for feature cards
            const featureCards = document.querySelectorAll('.feature-card');
            featureCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 200}ms`;
            });

            // Dropdown functionality
            const userDropdownButton = document.getElementById('userDropdown');
            const dropdownMenu = document.getElementById('dropdownMenu');

            if (userDropdownButton && dropdownMenu) {
                userDropdownButton.addEventListener('click', (e) => {
                    e.stopPropagation();
                    dropdownMenu.classList.toggle('hidden');
                });

                document.addEventListener('click', () => {
                    dropdownMenu.classList.add('hidden');
                });

                dropdownMenu.addEventListener('click', (e) => {
                    e.stopPropagation();
                });
            }
        });
    </script>
</body>
</html>

