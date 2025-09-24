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
                        'scale-up': 'scaleUp 0.5s ease-out forwards',
                    },
                    keyframes: {
                        fadeIn: { from: { opacity: 0, transform: 'translateY(20px)' }, to: { opacity: 1, transform: 'translateY(0)' } },
                        scaleUp: { from: { opacity: 0, transform: 'scale(0.9)' }, to: { opacity: 1, transform: 'scale(1)' } },
                    }
                }
            }
        }
    </script>
    <style>
        .glass-strong { backdrop-filter: blur(40px); background: rgba(255, 255, 255, 0.8); border: 1px solid rgba(255, 255, 255, 0.3); }
        .text-balance { text-wrap: balance; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-sky-50">
    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-gradient-to-r from-blue-500/20 to-sky-600/20 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-gradient-to-r from-cyan-400/20 to-blue-400/20 rounded-full blur-3xl opacity-50"></div>
    </div>

    @include('layouts.navbar')

    <main class="container mx-auto px-6 py-12 animate-fade-in">
        <div class="bg-white/80 backdrop-blur-xl border border-gray-200/50 rounded-3xl shadow-lg max-w-4xl mx-auto p-8 md:p-12 animate-scale-up">

            <div class="text-center mb-8">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 text-balance">
                    Hasil Analisis Kulit
                </h1>
                <p class="text-lg text-gray-600">
                    Berikut adalah hasil prediksi berdasarkan gambar yang Anda unggah.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-center">
                <!-- Gambar Pengguna -->
                <div class="text-center md:text-left">
                    <img src="{{ Storage::url($result->image_path) }}" alt="Gambar yang dianalisis" class="w-full mx-auto max-w-sm object-cover rounded-2xl shadow-lg">
                </div>

                <!-- Hasil Prediksi -->
                <div class="text-center md:text-left">
                    <p class="text-base text-gray-500 font-medium">Hasil Prediksi</p>
                    <h2 class="text-5xl font-extrabold bg-gradient-to-r from-blue-600 to-sky-600 bg-clip-text text-transparent mt-1">
                        {{ $result->prediction }}
                    </h2>

                    <div class="mt-6">
                        <p class="text-base text-gray-500 font-medium">Tingkat Keyakinan</p>
                        <div class="flex items-center gap-4 mt-2">
                             <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                                @php
                                    $confidenceValue = (float) rtrim($result->confidence, '%');
                                @endphp
                                <div class="bg-blue-600 h-4 rounded-full" style="width: {{ $confidenceValue }}%"></div>
                            </div>
                            <span class="text-xl font-bold text-blue-600 w-24 text-right">{{ $result->confidence }}</span>
                        </div>
                    </div>

                    <div class="mt-8 bg-amber-100/60 border-l-4 border-amber-500 text-amber-800 p-4 rounded-r-lg text-sm">
                        <strong>Penting:</strong> Hasil ini adalah prediksi dari model AI dan **bukan diagnosis medis**. Segera konsultasikan dengan dokter atau ahli dermatologi untuk mendapatkan diagnosis yang akurat.
                    </div>
                </div>
            </div>

            {{-- BAGIAN BARU: Detail dan Rekomendasi --}}
            @if(isset($details))
            <div class="mt-12 border-t border-gray-200/80 pt-8">
                <p class="text-gray-700 text-lg leading-relaxed">{{ $details['short_description'] }}</p>

                <div class="mt-8 space-y-6">
                    <!-- Rekomendasi Utama -->
                    <div>
                        <h4 class="text-xl font-bold text-gray-800 mb-3 flex items-center">
                            <svg class="w-6 h-6 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                            Rekomendasi Perawatan
                        </h4>
                        <p class="text-gray-600 pl-9">{{ $details['main_recommendation'] }}</p>
                    </div>

                    <!-- Kapan Harus ke Dokter -->
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                        <h4 class="text-xl font-bold text-red-800 mb-2 flex items-center">
                            <svg class="w-6 h-6 mr-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            Kapan Harus ke Dokter?
                        </h4>
                        <p class="text-red-700 pl-9">{{ $details['when_to_see_a_doctor'] }}</p>
                    </div>
                </div>
            </div>
            @endif

            <div class="mt-12 border-t border-gray-200/80 pt-8 flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="{{ route('riwayat') }}" class="w-full sm:w-auto px-6 py-3 bg-gray-200 text-gray-800 font-semibold rounded-lg hover:bg-gray-300 transition-colors">
                    Lihat Semua Riwayat
                </a>
                <a href="{{ route('deteksi') }}" class="w-full sm:w-auto px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                    Deteksi Gambar Lain
                </a>
            </div>
        </div>
    </main>
</body>
</html>
