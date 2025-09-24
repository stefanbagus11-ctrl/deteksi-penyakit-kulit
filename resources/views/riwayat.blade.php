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
        .glass-strong { backdrop-filter: blur(40px); background: rgba(255, 255, 255, 0.8); border: 1px solid rgba(255, 255, 255, 0.3); }
        .text-balance { text-wrap: balance; }
        .history-card { animation: slideUpItem 0.5s ease-out forwards; }
        #detailModal.hidden { pointer-events: none; }
        #modalContent { transition: all 0.3s ease-out; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-sky-50">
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
            @forelse ($riwayatData as $index => $item)
                <div class="history-card bg-white/80 backdrop-blur-xl border border-gray-200/50 rounded-2xl shadow-sm p-5 flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-6 hover:shadow-lg hover:scale-[1.01] transition-all duration-300" style="animation-delay: {{ $index * 100 }}ms;">
                    <img src="{{ Storage::url($item->image_path) }}" alt="Gambar Kulit {{ $item->id }}" class="w-24 h-24 md:w-32 md:h-32 object-cover rounded-xl flex-shrink-0">
                    <div class="flex-grow text-center sm:text-left">
                        <p class="text-sm text-gray-500">{{ $item->created_at->format('d F Y') }}</p>
                        <h3 class="text-xl md:text-2xl font-bold text-gray-800 mt-1">{{ $item->prediction }}</h3>
                        <p class="text-md text-blue-600 font-semibold mt-1">Akurasi: {{ $item->confidence }}</p>
                    </div>
                    <button type="button" class="open-modal-btn px-4 py-2 bg-blue-100 text-blue-700 font-semibold rounded-lg text-sm hover:bg-blue-200 transition-colors whitespace-nowrap mt-4 sm:mt-0"
                        data-prediction="{{ $item->prediction }}"
                        data-confidence="{{ $item->confidence }}"
                        data-tanggal="{{ $item->created_at->format('d F Y, H:i') }}"
                        data-gambar="{{ Storage::url($item->image_path) }}">
                        Lihat Detail
                    </button>
                </div>
            @empty
                <div class="text-center bg-white/80 backdrop-blur-xl border border-gray-200/50 rounded-2xl shadow-sm p-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" /></svg>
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

    <!-- Modal Structure -->
    <div id="detailModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl m-4 transform transition-all duration-300 scale-95 opacity-0 overflow-hidden" id="modalContent">

            <div class="flex justify-between items-start p-6 border-b border-gray-200">
                <div>
                    <p class="text-sm text-gray-500" id="modalDate"></p>
                    <h3 class="text-2xl font-bold text-gray-800" id="modalTitle">Detail Hasil</h3>
                </div>
                <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600 text-3xl font-light">&times;</button>
            </div>

            <div class="p-6 max-h-[70vh] overflow-y-auto">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <img id="modalImage" src="" alt="Detail Gambar Kulit" class="w-full h-auto object-cover rounded-xl mb-4 shadow-md">
                        <div class="space-y-3 text-center md:text-left bg-slate-50 p-4 rounded-lg border">
                            <div>
                                <p class="text-sm text-gray-500">Prediksi Penyakit</p>
                                <p class="font-bold text-xl text-blue-600" id="modalPrediction"></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Tingkat Akurasi</p>
                                <p class="font-semibold text-gray-800" id="modalConfidence"></p>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-5">
                        <div>
                            <h4 class="font-bold text-lg text-gray-800 mb-2 flex items-center"><svg class="w-5 h-5 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>Deskripsi</h4>
                            <p class="text-gray-600 text-sm leading-relaxed" id="modalDescription"></p>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg text-gray-800 mb-2 flex items-center"><svg class="w-5 h-5 mr-2 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Rekomendasi Perawatan</h4>
                            <p class="text-gray-600 text-sm leading-relaxed" id="modalRecommendation"></p>
                        </div>
                        <div class="bg-amber-100/60 border-l-4 border-amber-500 text-amber-800 p-3 rounded-r-lg text-sm">
                            <h4 class="font-bold mb-1 flex items-center"><svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>Kapan Harus ke Dokter?</h4>
                            <p id="modalDoctor"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mengambil data detail yang dikirim dari controller dan mengubahnya menjadi objek JavaScript
            const allDetails = @json($allDetails);

            const modal = document.getElementById('detailModal');
            const modalContent = document.getElementById('modalContent');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const openModalBtns = document.querySelectorAll('.open-modal-btn');

            // Elemen di dalam Modal
            const modalTitle = document.getElementById('modalTitle');
            const modalImage = document.getElementById('modalImage');
            const modalDate = document.getElementById('modalDate');
            const modalPrediction = document.getElementById('modalPrediction');
            const modalConfidence = document.getElementById('modalConfidence');
            const modalDescription = document.getElementById('modalDescription');
            const modalRecommendation = document.getElementById('modalRecommendation');
            const modalDoctor = document.getElementById('modalDoctor');

            const openModal = (data) => {
                // Mengisi data dasar dari tombol
                modalTitle.textContent = `Detail: ${data.prediction}`;
                modalImage.src = data.gambar;
                modalDate.textContent = data.tanggal;
                modalPrediction.textContent = data.prediction;
                modalConfidence.textContent = data.confidence;

                // Mencari dan mengisi data detail dari objek 'allDetails'
                // Kunci pencarian diubah untuk menghapus spasi (jika ada) agar cocok dengan kunci di controller
                const predictionKey = data.prediction.replace(/ /g, '_');
                const details = allDetails[predictionKey];

                if (details) {
                    modalDescription.textContent = details.short_description;
                    modalRecommendation.textContent = details.main_recommendation;
                    modalDoctor.textContent = details.when_to_see_a_doctor;
                } else {
                    // Fallback jika detail tidak ditemukan
                    modalDescription.textContent = 'Informasi detail untuk kondisi ini tidak tersedia.';
                    modalRecommendation.textContent = '-';
                    modalDoctor.textContent = 'Selalu konsultasikan dengan dokter jika Anda memiliki kekhawatiran mengenai kondisi kulit Anda.';
                }

                // Menampilkan modal dengan animasi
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
                        prediction: btn.dataset.prediction,
                        confidence: btn.dataset.confidence,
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
