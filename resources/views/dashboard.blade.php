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
        
        .dropdown {
            display: none;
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
    @include('navbar')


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
            <!-- Feature Card 1 -->
            <div class="feature-card glass rounded-2xl p-8 group animate-slide-up" style="animation-delay: 0ms;">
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
               <a href="{{ route('deteksi') }}" 
                class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition-colors">
                    Mulai Deteksi
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            <!-- Feature Card 2 -->
            <div class="feature-card glass rounded-2xl p-8 group animate-slide-up" style="animation-delay: 200ms;">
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
                <a href="/riwayat" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition-colors">
                    Lihat Riwayat
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            <!-- Feature Card 3 -->
            <div class="feature-card glass rounded-2xl p-8 group animate-slide-up" style="animation-delay: 400ms;">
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
                <a href="/tips" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 transition-colors">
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
        // Navigation functionality
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                // Remove active class from all nav items
                document.querySelectorAll('.nav-item').forEach(nav => {
                    nav.classList.remove('text-blue-600');
                    nav.classList.add('text-gray-600', 'hover:text-gray-900');
                    const indicator = nav.querySelector('div');
                    if (indicator) indicator.remove();
                });
                
                // Add active class to clicked item
                this.classList.remove('text-gray-600', 'hover:text-gray-900');
                this.classList.add('text-blue-600');
                
                // Add indicator
                const indicator = document.createElement('div');
                indicator.className = 'absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-600 to-blue-700 rounded-full';
                this.appendChild(indicator);
            });
        });

        // Dropdown functionality
        const userDropdown = document.getElementById('userDropdown');
        const dropdownMenu = document.getElementById('dropdownMenu');

        userDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdownMenu.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            dropdownMenu.classList.remove('show');
        });

        // Prevent dropdown from closing when clicking inside
        dropdownMenu.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        // Add stagger animation to feature cards
        const featureCards = document.querySelectorAll('.feature-card');
        featureCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 200}ms`;
        });
    </script>
</body>
</html>
