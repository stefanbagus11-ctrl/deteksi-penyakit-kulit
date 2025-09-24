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
                    animation: {
                        'fade-in': 'fadeIn 1s ease-out forwards',
                        'slide-up': 'slideUp 0.8s ease-out forwards'
                    },
                    keyframes: {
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
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
        .accordion-item.active .accordion-content {
            max-height: 1000px; /* Cukup besar untuk menampung konten */
            padding-top: 1rem;
            padding-bottom: 1.5rem;
        }
        .accordion-item.active .accordion-arrow {
            transform: rotate(180deg);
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

    @php
    // Data lengkap untuk 22 penyakit
    $tipsData = [
        'Acne' => [
            'description' => 'Jerawat adalah kondisi kulit umum yang disebabkan oleh folikel rambut yang tersumbat oleh minyak dan sel kulit mati.',
            'care' => [
                'Cuci wajah dua kali sehari dengan pembersih yang lembut.',
                'Gunakan produk perawatan kulit non-komedogenik (tidak menyumbat pori).',
                'Hindari memencet jerawat untuk mencegah peradangan dan bekas luka.'
            ],
            'prevention' => [
                'Jaga kebersihan sarung bantal dan handuk secara teratur.',
                'Kelola stres dan pastikan istirahat yang cukup.',
                'Perhatikan pola makan dengan mengurangi konsumsi makanan tinggi gula dan olahan.'
            ]
        ],
        'Actinic_Keratosis' => [
            'description' => 'Bercak kasar dan bersisik yang terbentuk pada kulit setelah terpapar sinar matahari dalam jangka panjang, berpotensi menjadi kanker kulit.',
            'care' => [
                'Lakukan pemeriksaan kulit rutin untuk memantau perubahan.',
                'Gunakan produk pelembap untuk menjaga kulit tetap terhidrasi.'
            ],
            'prevention' => [
                'Lindungi kulit dari sinar matahari dengan tabir surya SPF 30+ setiap hari.',
                'Gunakan pakaian pelindung dan topi saat berada di luar ruangan.'
            ]
        ],
        'Benign_tumors' => [
            'description' => 'Tumor kulit yang tidak bersifat kanker, seperti kista, tahi lalat, atau skin tag.',
            'care' => [
                'Pantau setiap perubahan pada ukuran, bentuk, atau warna.',
                'Jaga area tersebut tetap bersih untuk menghindari iritasi.'
            ],
            'prevention' => [
                'Hindari memencet atau mencoba menghilangkannya sendiri.',
                'Lindungi dari gesekan berlebihan dengan pakaian atau perhiasan.'
            ]
        ],
        'Bullous' => [
            'description' => 'Penyakit kulit langka yang ditandai dengan pembentukan lepuh (bullae) besar yang berisi cairan.',
            'care' => [
                'Hindari memecahkan lepuh untuk mencegah infeksi.',
                'Jaga area kulit tetap bersih dengan pembersih yang sangat lembut.'
            ],
            'prevention' => [
                'Perban lepuh dengan perban steril jika diperlukan untuk melindunginya dari gesekan.',
                'Kenali pemicu dan konsultasikan dengan dokter untuk penanganan medis.'
            ]
        ],
        'Candidiasis' => [
            'description' => 'Infeksi jamur yang disebabkan oleh Candida, seringkali terjadi di area kulit yang hangat dan lembap.',
            'care' => [
                'Aplikasikan krim atau bedak antijamur topikal sesuai petunjuk.',
                'Ganti pakaian, terutama pakaian dalam, setiap hari.'
            ],
            'prevention' => [
                'Jaga area yang rentan (seperti lipatan kulit) tetap kering dan bersih.',
                'Gunakan pakaian berbahan katun yang longgar dan menyerap keringat.'
            ]
        ],
        'DrugEruption' => [
            'description' => 'Ruam yang muncul sebagai reaksi alergi terhadap obat-obatan tertentu.',
            'care' => [
                'Gunakan kompres dingin atau mandi oatmeal untuk meredakan gatal.',
                'Oleskan losion calamine untuk menenangkan kulit.'
            ],
            'prevention' => [
                'Hentikan segera konsumsi obat yang dicurigai (setelah konsultasi dokter).',
                'Jangan menggaruk ruam untuk menghindari infeksi sekunder.'
            ]
        ],
        'Eczema' => [
            'description' => 'Eksim (dermatitis atopik) adalah kondisi peradangan pada kulit yang ditandai dengan kulit kering, gatal, dan ruam kemerahan.',
            'care' => [
                'Gunakan pelembap (moisturizer) hipoalergenik secara teratur, terutama setelah mandi.',
                'Gunakan kompres dingin untuk meredakan gatal yang hebat.',
                'Mandi dengan air hangat (bukan panas) dalam waktu singkat.'
            ],
            'prevention' => [
                'Kenali dan hindari pemicu seperti sabun keras, deterjen, atau bahan pakaian tertentu (misal: wol).',
                'Jaga kelembapan udara di dalam ruangan dengan humidifier.',
                'Pilih pakaian yang terbuat dari bahan lembut seperti katun.'
            ]
        ],
        'Infestations_Bites' => [
            'description' => 'Reaksi kulit akibat gigitan serangga (misalnya nyamuk, kutu) atau infestasi parasit (misalnya kudis).',
            'care' => [
                'Bersihkan area gigitan dengan sabun dan air.',
                'Gunakan kompres es atau krim hidrokortison untuk mengurangi gatal dan bengkak.'
            ],
            'prevention' => [
                'Gunakan losion anti serangga saat berada di luar ruangan.',
                'Hindari area yang diketahui banyak serangga, terutama saat fajar dan senja.'
            ]
        ],
        'Lichen' => [
            'description' => 'Ruam gatal, seringkali berwarna ungu, yang bisa muncul di kulit, rambut, atau kuku.',
            'care' => [
                'Gunakan pelembap dan krim anti-gatal untuk meredakan gejala.',
                'Mandi dengan air dingin dapat membantu mengurangi rasa gatal.'
            ],
            'prevention' => [
                'Hindari menggaruk area yang gatal untuk mencegah iritasi lebih lanjut.',
                'Kelola stres, karena stres dapat menjadi pemicu kondisi ini.'
            ]
        ],
        'Lupus' => [
            'description' => 'Penyakit autoimun kronis yang bisa menyebabkan ruam kulit berbentuk kupu-kupu di wajah, serta gejala lain pada organ tubuh.',
            'care' => [
                'Gunakan produk perawatan kulit yang sangat lembut dan bebas pewangi.',
                'Ikuti rencana perawatan yang direkomendasikan oleh dokter spesialis.'
            ],
            'prevention' => [
                'Sangat penting untuk melindungi kulit dari sinar matahari dengan tabir surya SPF tinggi dan pakaian pelindung.',
                'Hindari stres dan kelelahan yang dapat memicu gejala.'
            ]
        ],
        'Moles' => [
            'description' => 'Bintik coklat pada kulit yang terbentuk dari sel pigmen, biasanya tidak berbahaya.',
            'care' => [
                'Periksa tahi lalat secara rutin (sebulan sekali) menggunakan aturan ABCDE.',
                'Jaga area sekitar tahi lalat tetap bersih.'
            ],
            'prevention' => [
                'Gunakan tabir surya untuk melindungi tahi lalat dari paparan UV yang berlebihan.',
                'Hindari trauma atau cedera pada tahi lalat.'
            ]
        ],
        'Psoriasis' => [
            'description' => 'Psoriasis adalah penyakit autoimun kronis yang mempercepat siklus hidup sel kulit, menyebabkan sel menumpuk di permukaan kulit.',
            'care' => [
                'Gunakan salep atau krim pelembap yang kental untuk menjaga kelembapan kulit.',
                'Mandi dengan tambahan oatmeal koloid atau garam Epsom untuk meredakan gatal.',
                'Gunakan produk yang mengandung asam salisilat untuk membantu mengangkat sisik.'
            ],
            'prevention' => [
                'Hindari pemicu seperti stres, merokok, dan konsumsi alkohol berlebih.',
                'Jaga kulit dari luka atau goresan, karena dapat memicu lesi baru (fenomena Koebner).',
                'Paparan sinar matahari dalam jumlah sedang dapat membantu, tetapi hindari terbakar.'
            ]
        ],
        'Rosacea' => [
            'description' => 'Rosacea adalah kondisi kulit kronis yang menyebabkan kemerahan dan pembuluh darah yang terlihat di wajah, terkadang disertai benjolan.',
            'care' => [
                'Gunakan pembersih dan pelembap yang lembut dan diformulasikan untuk kulit sensitif.',
                'Lindungi wajah dari angin dan cuaca dingin yang ekstrem.',
                'Gunakan produk makeup berbasis mineral yang cenderung tidak mengiritasi.'
            ],
            'prevention' => [
                'Gunakan tabir surya berspektrum luas (SPF 30+) setiap hari.',
                'Hindari pemicu seperti makanan pedas, alkohol, minuman panas, dan stres.',
                'Jauhi produk perawatan kulit yang mengandung alkohol, parfum, atau bahan eksfoliasi keras.'
            ]
        ],
        'Seborrh_Keratoses' => [
            'description' => 'Tumor kulit non-kanker yang tampak seperti benjolan, seringkali berwarna coklat tua dan bertekstur seperti lilin atau keropeng.',
            'care' => [
                'Meskipun tidak berbahaya, jaga area tersebut tetap bersih dan lembap.',
                'Perhatikan tanda-tanda iritasi atau pendarahan.'
            ],
            'prevention' => [
                'Hindari menggosok atau menggaruk benjolan tersebut karena bisa menyebabkan iritasi.',
                'Lindungi dari paparan sinar matahari yang berlebihan.'
            ]
        ],
        'SkinCancer' => [
            'description' => 'Kanker kulit adalah pertumbuhan sel abnormal pada lapisan luar kulit. Tipe yang paling umum adalah karsinoma sel basal, karsinoma sel skuamosa, dan melanoma.',
            'care' => [
                'Segera konsultasikan dengan dokter kulit untuk diagnosis dan rencana perawatan yang tepat.',
                'Ikuti semua instruksi perawatan pasca-prosedur medis (jika ada) dengan saksama.',
            ],
            'prevention' => [
                'Gunakan tabir surya SPF 30+ setiap hari, bahkan saat cuaca mendung.',
                'Lakukan pemeriksaan kulit mandiri secara rutin untuk memantau perubahan.',
                'Kenakan pakaian pelindung seperti topi bertepi lebar dan kacamata hitam.'
            ]
        ],
        'Sun_Sunlight_Damage' => [
            'description' => 'Kerusakan kulit akibat paparan sinar UV berlebihan, yang menyebabkan kerutan, bintik-bintik, dan peningkatan risiko kanker kulit.',
            'care' => [
                'Gunakan produk perawatan kulit yang mengandung antioksidan seperti Vitamin C.',
                'Gunakan pelembap secara teratur untuk menjaga elastisitas kulit.'
            ],
            'prevention' => [
                'Gunakan tabir surya SPF 30+ setiap hari adalah hal yang wajib.',
                'Gunakan pakaian dan topi pelindung, serta cari tempat teduh.'
            ]
        ],
        'Tinea' => [
            'description' => 'Infeksi jamur yang sering disebut kurap, yang dapat menyerang berbagai area tubuh.',
            'care' => [
                'Gunakan krim atau bubuk antijamur yang dijual bebas sesuai petunjuk.',
                'Cuci pakaian, sprei, dan handuk dengan air panas untuk membunuh jamur.'
            ],
            'prevention' => [
                'Jaga kulit tetap bersih dan kering, terutama setelah berolahraga.',
                'Jangan berbagi barang pribadi seperti handuk atau sisir.'
            ]
        ],
        'Unknown_Normal' => [
            'description' => 'Kondisi kulit yang belum dapat diidentifikasi oleh sistem atau dianggap normal.',
            'care' => [
                'Tetap amati kondisi kulit untuk setiap perubahan yang mungkin terjadi.',
                'Lanjutkan rutinitas perawatan kulit dasar Anda.'
            ],
            'prevention' => [
                'Jaga kebersihan dan kelembapan kulit secara umum.',
                'Lindungi kulit dari paparan sinar matahari yang berlebihan.'
            ]
        ],
        'Vascular_Tumors' => [
            'description' => 'Benjolan kulit yang terdiri dari pembuluh darah, seperti hemangioma atau angioma.',
            'care' => [
                'Perhatikan jika ada perubahan ukuran, warna, atau terjadi pendarahan.',
                'Jaga area tersebut tetap bersih dan hindari cedera.'
            ],
            'prevention' => [
                'Biasanya tidak dapat dicegah karena seringkali bawaan lahir atau berkembang seiring waktu.',
                'Lindungi area tersebut dari trauma atau gesekan yang tidak perlu.'
            ]
        ],
        'Vasculitis' => [
            'description' => 'Peradangan pembuluh darah yang dapat menyebabkan ruam, bintik-bintik merah, dan nyeri sendi.',
            'care' => [
                'Istirahatkan area yang terkena dan ikuti saran medis dari dokter.',
                'Gunakan pelembap lembut untuk menjaga kulit tetap nyaman.'
            ],
            'prevention' => [
                'Kelola kondisi kesehatan yang mendasarinya sesuai anjuran dokter.',
                'Hindari pemicu yang diketahui dapat memperburuk kondisi.'
            ]
        ],
        'Vitiligo' => [
            'description' => 'Penyakit kulit yang menyebabkan hilangnya pigmen pada kulit, menghasilkan bercak putih.',
            'care' => [
                'Pertimbangkan penggunaan riasan kamuflase jika diinginkan untuk meratakan warna kulit.',
                'Diskusikan opsi perawatan dengan dokter kulit, seperti terapi cahaya.'
            ],
            'prevention' => [
                'Gunakan tabir surya dengan SPF tinggi untuk melindungi kulit yang tidak berpigmen dari terbakar.',
                'Hindari stres, karena dapat memicu penyebaran bercak pada beberapa orang.'
            ]
        ],
        'Warts' => [
            'description' => 'Benjolan kecil, bertekstur kasar yang disebabkan oleh virus Human Papillomavirus (HPV).',
            'care' => [
                'Gunakan produk perawatan kutil yang dijual bebas seperti asam salisilat.',
                'Jaga agar kutil tetap tertutup perban untuk mencegah penyebaran.'
            ],
            'prevention' => [
                'Hindari menggaruk atau mencungkil kutil.',
                'Jangan berbagi barang pribadi seperti handuk atau pisau cukur.'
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
            @forelse ($tipsData as $disease => $data)
            <div class="accordion-item bg-white/80 backdrop-blur-xl border border-gray-200/50 rounded-2xl shadow-sm overflow-hidden animate-slide-up" style="animation-delay: {{ $loop->index * 75 }}ms;">
                <button class="accordion-header w-full flex justify-between items-center text-left p-6 cursor-pointer hover:bg-gray-50/50 transition-colors">
                    <h2 class="text-xl font-semibold text-gray-800">{{ str_replace('_', ' ', $disease) }}</h2>
                    <svg class="accordion-arrow w-6 h-6 text-blue-600 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="accordion-content">
                    <div class="border-t border-gray-200/80">
                        <div class="space-y-6">
                             <p class="text-gray-700 text-base leading-relaxed">{{ $data['description'] }}</p>
                            <!-- Tips Perawatan -->
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 mb-2 flex items-center">
                                    <svg class="w-5 h-5 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                    Tips Perawatan
                                </h4>
                                <ul class="list-disc list-inside space-y-1 text-gray-600 pl-8">
                                    @foreach($data['care'] as $tip)
                                        <li>{{ $tip }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <!-- Tips Pencegahan -->
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 mb-2 flex items-center">
                                    <svg class="w-5 h-5 mr-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                    Tips Pencegahan
                                </h4>
                                <ul class="list-disc list-inside space-y-1 text-gray-600 pl-8">
                                     @foreach($data['prevention'] as $tip)
                                        <li>{{ $tip }}</li>
                                    @endforeach
                                </ul>
                            </div>
                             <p class="text-sm text-red-600 pt-4 border-t border-gray-200/80">
                                <strong>Penting:</strong> Informasi ini bersifat umum dan bukan pengganti nasihat medis profesional. Selalu konsultasikan dengan dokter untuk diagnosis yang tepat.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-center text-gray-600">Informasi tips tidak tersedia saat ini.</p>
            @endforelse
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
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

