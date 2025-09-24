<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skinalyze - Hasil Deteksi</title>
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
                    animation: {
                        'fade-in': 'fadeIn 1s ease-out forwards',
                        'slide-up': 'slideUp 0.8s ease-out forwards',
                        'spin': 'spin 1s linear infinite',
                    },
                    keyframes: {
                        fadeIn: { from: { opacity: 0, transform: 'translateY(20px)' }, to: { opacity: 1, transform: 'translateY(0)' } },
                        slideUp: { from: { opacity: 0, transform: 'translateY(40px)' }, to: { opacity: 1, transform: 'translateY(0)' } },
                        spin: { from: { transform: 'rotate(0deg)' }, to: { transform: 'rotate(360deg)' } },
                    }
                }
            }
        }
    </script>
    <style>
        .glass-strong { backdrop-filter: blur(40px); background: rgba(255, 255, 255, 0.8); border: 1px solid rgba(255, 255, 255, 0.3); }
        .text-balance { text-wrap: balance; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 1s ease-out forwards; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-sky-50">
    <!-- Animated background elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-gradient-to-r from-blue-500/20 to-sky-600/20 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-gradient-to-r from-cyan-400/20 to-blue-400/20 rounded-full blur-3xl opacity-50"></div>
    </div>

    @include('layouts.navbar')

    <main class="container mx-auto px-6 py-12 animate-fade-in">
        <div class="text-center mb-10">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 text-balance">
                Hasil Analisis Kulit Anda
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Berikut adalah hasil prediksi berdasarkan gambar yang Anda unggah.
            </p>
        </div>

        <div class="max-w-4xl mx-auto bg-white/80 backdrop-blur-xl border border-gray-200/50 rounded-2xl shadow-lg p-6 md:p-8">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <!-- Gambar Pengguna -->
                <div>
                    <h3 class="font-bold text-xl text-gray-800 mb-4">Gambar Anda</h3>
                    <img src="{{ asset('storage/' . $image_path) }}" alt="Gambar yang dideteksi" class="w-full h-auto object-cover rounded-xl shadow-md">
                </div>

                <!-- Hasil Prediksi -->
                <div class="text-center md:text-left">
                    <p class="text-sm text-gray-500">Hasil Prediksi</p>
                    <h2 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-sky-600 bg-clip-text text-transparent mt-1">
                        {{ $result['prediction'] ?? 'Tidak Dikenali' }}
                    </h2>

                    <div class="mt-6">
                        <p class="text-sm text-gray-500">Tingkat Kepercayaan</p>
                        <div class="w-full bg-gray-200 rounded-full h-4 mt-2 overflow-hidden">
                            @php
                                $confidenceValue = (float) rtrim($result['confidence'], '%');
                            @endphp
                            <div class="bg-blue-600 h-4 rounded-full text-xs font-medium text-blue-100 text-center p-0.5 leading-none" style="width: {{ $confidenceValue }}%">
                                {{ $result['confidence'] }}
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 bg-amber-100/60 border-l-4 border-amber-500 text-amber-800 p-4 rounded-r-lg text-sm">
                        <strong>Penting:</strong> Hasil ini adalah prediksi dari model AI dan bukan diagnosis medis. Segera konsultasikan dengan dokter atau ahli dermatologi untuk mendapatkan diagnosis yang akurat.
                    </div>

                    <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                        <a href="{{ route('deteksi') }}" class="w-full sm:w-auto px-6 py-3 bg-gray-200 text-gray-800 font-semibold rounded-lg hover:bg-gray-300 transition-colors text-center">
                            Coba Lagi
                        </a>
                        <a href="{{ route('tips') }}" class="w-full sm:w-auto px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors text-center">
                            Lihat Tips Perawatan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
