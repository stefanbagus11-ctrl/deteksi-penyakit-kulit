<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skinalyze - Tips Perawatan Kulit</title>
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
                        'fade-in': 'fadeIn 1s ease-out forwards',
                        'slide-up': 'slideUp 0.8s ease-out forwards'
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        fadeIn: {
                            from: { opacity: 0, transform: 'translateY(20px)' },
                            to: { opacity: 1, transform: 'translateY(0)' },
                        },
                        slideUp: {
                           from: { opacity: 0, transform: 'translateY(40px)' },
                           to: { opacity: 1, transform: 'translateY(0)' },
                        }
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
        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s ease-out, padding 0.5s ease-out;
            padding-left: 1.5rem; /* Corresponds to pl-6 */
            padding-right: 1.5rem; /* Corresponds to pr-6 */
        }
        .accordion-item.active .accordion-content {
            max-height: 500px; /* Adjust as needed */
            padding-top: 1rem; /* Corresponds to pt-4 */
            padding-bottom: 1.5rem; /* Corresponds to pb-6 */
        }
        .accordion-item.active .accordion-arrow {
            transform: rotate(180deg);
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-sky-50">
    <!-- Animated background elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-gradient-to-r from-blue-500/20 to-sky-600/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-gradient-to-r from-cyan-400/20 to-blue-400/20 rounded-full blur-3xl animate-float" style="animation-delay: 2s;"></div>
    </div>

    @include('layouts.navbar')

    @php
    $tipsData = [
        'Acne' => [
            'description' => 'Jerawat adalah kondisi kulit yang terjadi ketika folikel rambut tersumbat oleh minyak berlebih dan sel kulit mati, seringkali disertai peradangan.',
            'tips' => [
                'Jaga Kebersihan Wajah: Cuci muka dua kali sehari dengan pembersih lembut untuk menghilangkan kotoran dan minyak.',
                'Hindari Memencet Jerawat: Ini dapat menyebabkan peradangan lebih parah, bekas luka, dan infeksi.',
                'Gunakan Produk Non-Komedogenik: Pilih produk makeup dan perawatan kulit yang tidak menyumbat pori-pori.',
                'Pola Makan Sehat: Kurangi makanan berminyak dan manis, perbanyak konsumsi buah dan sayuran.'
            ]
        ],
        'Eczema' => [
            'description' => 'Eksim (dermatitis atopik) adalah kondisi peradangan pada kulit yang ditandai dengan kulit kering, gatal, dan munculnya ruam merah.',
            'tips' => [
                'Jaga Kelembapan Kulit: Gunakan pelembap (moisturizer) hipoalergenik secara teratur, terutama setelah mandi.',
                'Hindari Pemicu: Kenali dan hindari faktor yang memperburuk eksim, seperti sabun keras, deterjen, atau bahan pakaian tertentu (misal: wol).',
                'Mandi Air Hangat: Hindari mandi dengan air yang terlalu panas karena dapat menghilangkan minyak alami kulit.',
                'Kelola Stres: Stres dapat memicu atau memperburuk gejala eksim. Coba teknik relaksasi seperti meditasi atau yoga.'
            ]
        ],
        'Psoriasis' => [
            'description' => 'Psoriasis adalah penyakit autoimun kronis yang mempercepat siklus hidup sel kulit, menyebabkan sel menumpuk dengan cepat di permukaan kulit.',
            'tips' => [
                'Lembapkan Secara Rutin: Kulit yang kering dapat memperburuk psoriasis. Gunakan salep atau krim pelembap yang kental.',
                'Paparan Sinar Matahari Terkontrol: Sedikit paparan sinar matahari dapat membantu, tetapi hindari terbakar sinar matahari.',
                'Hindari Pemicu: Beberapa pemicu umum termasuk stres, merokok, dan konsumsi alkohol berlebih.',
                'Jangan Menggaruk: Menggaruk dapat memperburuk lesi dan menyebabkan infeksi.'
            ]
        ],
        'Rosacea' => [
            'description' => 'Rosacea adalah kondisi kulit umum yang menyebabkan kemerahan dan pembuluh darah yang terlihat di wajah Anda. Kadang juga bisa menimbulkan benjolan kecil berisi nanah.',
            'tips' => [
                'Kenali Pemicu Anda: Pemicu umum termasuk makanan pedas, alkohol, minuman panas, stres, dan paparan sinar matahari.',
                'Gunakan Tabir Surya: Lindungi wajah Anda setiap hari dengan tabir surya berspektrum luas (SPF 30 atau lebih tinggi).',
                'Perawatan Kulit Lembut: Gunakan pembersih dan pelembap yang lembut dan diformulasikan untuk kulit sensitif.',
                'Hindari Produk yang Mengiritasi: Jauhi produk yang mengandung alkohol, parfum, atau bahan eksfoliasi yang keras.'
            ]
        ],
         'SkinCancer' => [
            'description' => 'Kanker kulit adalah pertumbuhan sel abnormal pada lapisan luar kulit. Tipe yang paling umum adalah karsinoma sel basal, karsinoma sel skuamosa, dan melanoma.',
            'tips' => [
                'Gunakan Tabir Surya Setiap Hari: Ini adalah langkah paling penting. Gunakan SPF 30+ bahkan saat cuaca mendung.',
                'Cari Tempat Teduh: Batasi paparan sinar matahari langsung, terutama antara pukul 10 pagi hingga 4 sore.',
                'Kenakan Pakaian Pelindung: Topi bertepi lebar, kacamata hitam, dan baju lengan panjang dapat memberikan perlindungan ekstra.',
                'Periksa Kulit Anda Secara Teratur: Waspadai tahi lalat baru atau perubahan pada tahi lalat yang sudah ada. Segera konsultasikan dengan dokter jika ada yang mencurigakan.'
            ]
        ],
    ];
    @endphp

    <main class="relative z-10 container mx-auto px-6 py-12">
        <!-- Header Section -->
        <div class="text-center mb-12 animate-fade-in">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4 text-balance">
                Panduan & Tips Perawatan Kulit
            </h1>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                Temukan informasi dan tips bermanfaat untuk menjaga kesehatan kulit Anda berdasarkan berbagai kondisi.
            </p>
        </div>

        <!-- Accordion Section -->
        <div class="max-w-4xl mx-auto space-y-4">
            @foreach ($tipsData as $disease => $data)
            <div class="accordion-item bg-white/80 backdrop-blur-xl border border-gray-200/50 rounded-2xl shadow-sm overflow-hidden animate-slide-up" style="animation-delay: {{ $loop->index * 100 }}ms;">
                <button class="accordion-header w-full flex justify-between items-center text-left p-6 cursor-pointer hover:bg-gray-50/50 transition-colors">
                    <h2 class="text-xl font-semibold text-gray-800">{{ str_replace('_', ' ', $disease) }}</h2>
                    <svg class="accordion-arrow w-6 h-6 text-blue-600 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="accordion-content">
                    <div class="border-t border-gray-200/80 pt-4">
                        <p class="text-gray-600 mb-4">{{ $data['description'] }}</p>
                        <ul class="space-y-2 list-disc list-inside text-gray-700">
                             @foreach ($data['tips'] as $tip)
                                <li>{{ $tip }}</li>
                            @endforeach
                        </ul>
                        <p class="text-sm text-red-600 mt-4 italic">
                            <strong>Penting:</strong> Informasi ini bersifat umum dan bukan pengganti nasihat medis profesional. Selalu konsultasikan dengan dokter atau ahli dermatologi untuk diagnosis dan perawatan yang tepat.
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Dropdown functionality
            const userDropdownButton = document.getElementById('userDropdown');
            const dropdownMenu = document.getElementById('dropdownMenu');

            if (userDropdownButton) {
                userDropdownButton.addEventListener('click', (event) => {
                    event.stopPropagation();
                    dropdownMenu.classList.toggle('hidden');
                });

                document.addEventListener('click', (event) => {
                    if (!userDropdownButton.contains(event.target) && !dropdownMenu.contains(event.target)) {
                        dropdownMenu.classList.add('hidden');
                    }
                });
            }

            // Accordion functionality
            const accordionItems = document.querySelectorAll('.accordion-item');

            accordionItems.forEach(item => {
                const header = item.querySelector('.accordion-header');
                header.addEventListener('click', () => {
                    const isActive = item.classList.contains('active');
                    accordionItems.forEach(otherItem => otherItem.classList.remove('active'));
                    if (!isActive) {
                        item.classList.add('active');
                    }
                });
            });
        });
    </script>
</body>
</html>

