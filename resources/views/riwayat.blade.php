<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skinalyze - Riwayat Deteksi</title>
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
                        'slide-up-item': 'slideUpItem 0.5s ease-out forwards',
                    },
                    keyframes: {
                        fadeIn: { from: { opacity: 0, transform: 'translateY(20px)' }, to: { opacity: 1, transform: 'translateY(0)' } },
                        slideUpItem: { from: { opacity: 0, transform: 'translateY(30px)' }, to: { opacity: 1, transform: 'translateY(0)' } },
                    }
                }
            }
        }
    </script>
    <style>
        .glass-strong {
            backdrop-filter: blur(40px);
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .text-balance { text-wrap: balance; }
        .history-card {
            opacity: 0;
            animation: slideUpItem 0.5s ease-out forwards;
        }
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
                Riwayat Deteksi Anda
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Lihat kembali semua hasil analisis kulit yang pernah Anda lakukan.
            </p>
        </div>

        @php
            // CATATAN: Ini adalah data dummy untuk keperluan tampilan.
            // Blok ini hanya akan berjalan jika RiwayatController TIDAK mengirimkan variabel $riwayatData atau mengirim array KOSONG.
            // Cara yang benar nantinya adalah menghapus blok ini dan mengambil data dari controller.
            if (empty($riwayatData)) {
                $riwayatData = [
                    [
                        'id' => 1,
                        'penyakit' => 'Eczema',
                        'akurasi' => '95.4%',
                        'tanggal' => '24 September 2025',
                        'gambar' => 'https://placehold.co/400x400/a8edea/333?text=Kulit+1'
                    ],
                    [
                        'id' => 2,
                        'penyakit' => 'Acne',
                        'akurasi' => '88.7%',
                        'tanggal' => '15 Agustus 2025',
                        'gambar' => 'https://placehold.co/400x400/fed6e3/333?text=Kulit+2'
                    ],
                    [
                        'id' => 3,
                        'penyakit' => 'Psoriasis',
                        'akurasi' => '92.1%',
                        'tanggal' => '02 Juli 2025',
                        'gambar' => 'https://placehold.co/400x400/e0c3fc/333?text=Kulit+3'
                    ],
                ];
            }
        @endphp

        <div class="space-y-6">
            @forelse ($riwayatData as $index => $item)
                <div class="history-card bg-white/80 backdrop-blur-xl border border-gray-200/50 rounded-2xl shadow-sm p-5 flex items-center space-x-6 hover:shadow-lg hover:scale-[1.01] transition-all duration-300" style="animation-delay: {{ $index * 100 }}ms;">
                    <img src="{{ $item['gambar'] }}" alt="Gambar Kulit {{ $item['id'] }}" class="w-24 h-24 md:w-32 md:h-32 object-cover rounded-xl flex-shrink-0">
                    <div class="flex-grow">
                        <p class="text-sm text-gray-500">{{ $item['tanggal'] }}</p>
                        <h3 class="text-xl md:text-2xl font-bold text-gray-800 mt-1">{{ $item['penyakit'] }}</h3>
                        <p class="text-md text-blue-600 font-semibold mt-1">Akurasi: {{ $item['akurasi'] }}</p>
                    </div>
                    <a href="#" class="px-4 py-2 bg-blue-100 text-blue-700 font-semibold rounded-lg text-sm hover:bg-blue-200 transition-colors whitespace-nowrap">
                        Lihat Detail
                    </a>
                </div>
            @empty
                <div class="text-center bg-white/80 backdrop-blur-xl border border-gray-200/50 rounded-2xl shadow-sm p-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                    </svg>
                    <h3 class="mt-2 text-lg font-medium text-gray-900">Tidak Ada Riwayat</h3>
                    <p class="mt-1 text-sm text-gray-500">Anda belum pernah melakukan deteksi kulit.</p>
                    <div class="mt-6">
                        <a href="{{ route('deteksi') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Mulai Deteksi Pertama Anda
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </main>

</body>
</html>

