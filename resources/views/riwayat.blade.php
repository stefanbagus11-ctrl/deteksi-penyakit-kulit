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
            animation: slideUpItem 0.5s ease-out forwards;
        }
        #detailModal.hidden {
            pointer-events: none;
        }
        #modalContent {
            transition: all 0.3s ease-out;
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

        <div class="space-y-6">
            {{-- Loop ini sekarang HANYA akan menampilkan data yang dikirim dari RiwayatController --}}
            @forelse ($riwayatData as $index => $item)
                <div class="history-card bg-white/80 backdrop-blur-xl border border-gray-200/50 rounded-2xl shadow-sm p-5 flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-6 hover:shadow-lg hover:scale-[1.01] transition-all duration-300" style="animation-delay: {{ $index * 100 }}ms;">
                    <img src="{{ $item['gambar'] }}" alt="Gambar Kulit {{ $item['id'] }}" class="w-24 h-24 md:w-32 md:h-32 object-cover rounded-xl flex-shrink-0">
                    <div class="flex-grow text-center sm:text-left">
                        <p class="text-sm text-gray-500">{{ $item['tanggal'] }}</p>
                        <h3 class="text-xl md:text-2xl font-bold text-gray-800 mt-1">{{ $item['penyakit'] }}</h3>
                        <p class="text-md text-blue-600 font-semibold mt-1">Akurasi: {{ $item['akurasi'] }}</p>
                    </div>
                    <button type="button" class="open-modal-btn px-4 py-2 bg-blue-100 text-blue-700 font-semibold rounded-lg text-sm hover:bg-blue-200 transition-colors whitespace-nowrap mt-4 sm:mt-0"
                        data-penyakit="{{ $item['penyakit'] }}"
                        data-akurasi="{{ $item['akurasi'] }}"
                        data-tanggal="{{ $item['tanggal'] }}"
                        data-gambar="{{ $item['gambar'] }}">
                        Lihat Detail
                    </button>
                </div>
            @empty
                <div class="text-center bg-white/80 backdrop-blur-xl border border-gray-200/50 rounded-2xl shadow-sm p-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                    </svg>
                    <h3 class="mt-2 text-lg font-medium text-gray-900">Tidak Ada Riwayat</h3>
                    <p class="mt-1 text-sm text-gray-500">Anda belum pernah melakukan deteksi kulit.</p>
                    <div class="mt-6">
                        <a href="{{ route('deteksi') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                            Mulai Deteksi Pertama Anda
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </main>

    <!-- Modal Structure (awalnya tersembunyi) -->
    <div id="detailModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md m-4 transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-2xl font-bold text-gray-800" id="modalTitle">Detail Hasil</h3>
                    <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <img id="modalImage" src="" alt="Detail Gambar Kulit" class="w-full h-64 object-cover rounded-xl mb-4">
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-500">Tanggal Deteksi</p>
                        <p class="font-semibold text-gray-800" id="modalDate"></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Prediksi Penyakit</p>
                        <p class="font-bold text-xl text-blue-600" id="modalPenyakit"></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Tingkat Akurasi</p>
                        <p class="font-semibold text-gray-800" id="modalAkurasi"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('detailModal');
            const modalContent = document.getElementById('modalContent');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const openModalBtns = document.querySelectorAll('.open-modal-btn');

            const modalTitle = document.getElementById('modalTitle');
            const modalImage = document.getElementById('modalImage');
            const modalDate = document.getElementById('modalDate');
            const modalPenyakit = document.getElementById('modalPenyakit');
            const modalAkurasi = document.getElementById('modalAkurasi');

            const openModal = (data) => {
                modalTitle.textContent = `Detail: ${data.penyakit}`;
                modalImage.src = data.gambar;
                modalImage.alt = `Gambar ${data.penyakit}`;
                modalDate.textContent = data.tanggal;
                modalPenyakit.textContent = data.penyakit;
                modalAkurasi.textContent = data.akurasi;

                modal.classList.remove('hidden');
                setTimeout(() => {
                    modalContent.classList.remove('scale-95', 'opacity-0');
                }, 10);
            };

            const closeModal = () => {
                modalContent.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 300);
            };

            openModalBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const data = {
                        penyakit: btn.dataset.penyakit,
                        akurasi: btn.dataset.akurasi,
                        tanggal: btn.dataset.tanggal,
                        gambar: btn.dataset.gambar
                    };
                    openModal(data);
                });
            });

            closeModalBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeModal();
                }
            });
        });
    </script>
</body>
</html>

