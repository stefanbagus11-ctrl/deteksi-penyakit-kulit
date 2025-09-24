<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skinalyze - Deteksi Kulit</title>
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
        .glass-strong {
            backdrop-filter: blur(40px);
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .text-balance { text-wrap: balance; }
        .drag-area {
            transition: all 0.3s ease;
        }
        .drag-area.active {
            background-color: rgba(59, 130, 246, 0.1);
            border-color: #3b82f6;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-sky-50">
    <!-- Animated background elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-gradient-to-r from-blue-500/20 to-sky-600/20 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-gradient-to-r from-cyan-400/20 to-blue-400/20 rounded-full blur-3xl opacity-50" style="animation: float 8s ease-in-out infinite 2s;"></div>
    </div>

    @include('layouts.navbar')

    <main class="container mx-auto px-6 py-12 animate-fade-in">
        <div class="text-center mb-10">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 text-balance">
                Deteksi Kondisi Kulit
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Unggah gambar untuk dianalisis oleh AI kami. Dapatkan hasil awal dalam hitungan detik.
            </p>
        </div>

        <div class="max-w-4xl mx-auto">
            <form id="uploadForm" action="{{ route('deteksi.process') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="bg-white/80 backdrop-blur-xl border border-gray-200/50 rounded-2xl shadow-md p-6 lg:p-8">

                    {{-- Menampilkan pesan error dari Controller --}}
                    @if(session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6" role="alert">
                            <p class="font-bold">Terjadi Kesalahan</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    <div id="upload-container">
                        <label for="image-upload" id="drag-area" class="drag-area flex flex-col items-center justify-center w-full h-64 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:bg-gray-100/50">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <svg class="w-10 h-10 mb-4 text-blue-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                </svg>
                                <p class="mb-2 text-sm text-gray-600"><span class="font-semibold">Klik untuk mengunggah</span> atau seret dan lepas</p>
                                <p class="text-xs text-gray-500">PNG, JPG, atau JPEG (MAX. 2MB)</p>
                            </div>
                            <input id="image-upload" name="image" type="file" class="hidden" accept="image/png, image/jpeg, image/jpg" />
                        </label>
                    </div>

                    <div id="preview-container" class="hidden text-center">
                        <p class="text-sm font-medium text-gray-700 mb-4">Pratinjau Gambar:</p>
                        <img id="image-preview" src="#" alt="Pratinjau Gambar" class="max-h-64 mx-auto rounded-lg shadow-md mb-4"/>
                        <button type="button" id="change-image-btn" class="text-sm text-blue-600 hover:underline">Ganti Gambar</button>
                    </div>

                    <div class="mt-6 text-center">
                        <button id="submit-btn" type="submit" class="hidden inline-flex items-center justify-center px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-300 disabled:bg-gray-400 disabled:cursor-not-allowed">
                            <span id="button-text">Proses Deteksi</span>
                            <svg id="loading-spinner" class="hidden animate-spin ml-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const uploadForm = document.getElementById('uploadForm');
            const uploadContainer = document.getElementById('upload-container');
            const dragArea = document.getElementById('drag-area');
            const fileInput = document.getElementById('image-upload');
            const previewContainer = document.getElementById('preview-container');
            const imagePreview = document.getElementById('image-preview');
            const submitBtn = document.getElementById('submit-btn');
            const changeImageBtn = document.getElementById('change-image-btn');
            const buttonText = document.getElementById('button-text');
            const loadingSpinner = document.getElementById('loading-spinner');

            function showPreview(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    uploadContainer.classList.add('hidden');
                    previewContainer.classList.remove('hidden');
                    submitBtn.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }

            // Drag and drop events
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dragArea.addEventListener(eventName, e => {
                    e.preventDefault();
                    e.stopPropagation();
                }, false);
            });

            ['dragenter', 'dragover'].forEach(eventName => {
                dragArea.addEventListener(eventName, () => dragArea.classList.add('active'), false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dragArea.addEventListener(eventName, () => dragArea.classList.remove('active'), false);
            });

            dragArea.addEventListener('drop', e => {
                const dt = e.dataTransfer;
                const files = dt.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    showPreview(files[0]);
                }
            });

            // File input change event
            fileInput.addEventListener('change', () => {
                if (fileInput.files && fileInput.files[0]) {
                    showPreview(fileInput.files[0]);
                }
            });

            // Change image button
            changeImageBtn.addEventListener('click', () => {
                fileInput.value = ''; // Reset file input
                uploadContainer.classList.remove('hidden');
                previewContainer.classList.add('hidden');
                submitBtn.classList.add('hidden');
            });

            // Form submission event
            uploadForm.addEventListener('submit', function() {
                submitBtn.disabled = true;
                buttonText.textContent = 'Menganalisis...';
                loadingSpinner.classList.remove('hidden');
            });
        });
    </script>
</body>
</html>
