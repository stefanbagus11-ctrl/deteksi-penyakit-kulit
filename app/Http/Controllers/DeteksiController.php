<?php

namespace App\Http\Controllers;

use App\Models\Detection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DeteksiController extends Controller
{
    /**
     * Menampilkan halaman form upload deteksi.
     */
    public function index(): View
    {
        return view('deteksi');
    }

    /**
     * Memproses gambar yang diunggah dan menampilkan hasilnya.
     */
    public function process(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:5120', // Max 5MB
        ]);

        try {
            $image = $request->file('image');
            $response = Http::timeout(60)
                ->attach('image', file_get_contents($image), $image->getClientOriginalName())
                ->post('http://127.0.0.1:5000/predict');

            if ($response->failed()) {
                $error = $response->json()['error'] ?? 'Gagal terhubung ke server AI.';
                return back()->with('error', 'Terjadi kesalahan: ' . $error)->withInput();
            }

            $result = $response->json();
            $path = $image->store('detections', 'public');

            $detection = Detection::create([
                'user_id'    => Auth::id(),
                'image_path' => $path,
                'prediction' => $result['prediction'],
                'confidence' => $result['confidence'],
            ]);

            return redirect()->route('deteksi.hasil', ['detection' => $detection->id]);

        } catch (\Exception $e) {
            return back()->with('error', 'Tidak dapat terhubung ke server analisis. Pastikan server sudah berjalan.')->withInput();
        }
    }

    /**
     * Menampilkan halaman hasil deteksi beserta detailnya.
     */
    public function showResult(Detection $detection): View
    {
        if ($detection->user_id !== Auth::id()) {
            abort(403, 'Anda tidak diizinkan untuk melihat hasil deteksi ini.');
        }

        // Mengambil detail informasi penyakit berdasarkan hasil prediksi
        $details = $this->getSkinConditionDetails($detection->prediction);

        return view('hasil-deteksi', [
            'result' => $detection,
            'details' => $details, // Mengirim data detail ke view
        ]);
    }

    /**
     * Helper function untuk mendapatkan detail informasi penyakit.
     * Dalam aplikasi nyata, ini bisa berasal dari database atau file konfigurasi.
     *
     * @param string $predictionName Nama penyakit dari hasil prediksi.
     * @return array|null
     */
    private function getSkinConditionDetails(string $predictionName): ?array
    {
        // Menghapus spasi dan karakter non-alfanumerik untuk mencocokkan kunci
        $key = str_replace([' ', '_'], '', $predictionName);

        $allDetails = [
            'Acne' => [
                'short_description' => 'Jerawat adalah kondisi kulit umum yang disebabkan oleh folikel rambut yang tersumbat oleh minyak dan sel kulit mati.',
                'main_recommendation' => 'Cuci wajah dua kali sehari dengan pembersih lembut. Gunakan produk non-komedogenik. Hindari memencet jerawat. Pertimbangkan penggunaan produk dengan benzoyl peroxide atau salicylic acid.',
                'when_to_see_a_doctor' => 'Jika jerawat parah (kistik), tidak membaik dengan perawatan di rumah, atau menyebabkan bekas luka, segera konsultasikan dengan dokter kulit.'
            ],
            'ActinicKeratosis' => [
                'short_description' => 'Bercak kasar dan bersisik yang terbentuk pada kulit setelah terpapar sinar matahari dalam jangka panjang, berpotensi menjadi kanker kulit.',
                'main_recommendation' => 'Lindungi kulit dari sinar matahari dengan tabir surya SPF 30+ setiap hari, pakaian pelindung, dan topi. Lakukan pemeriksaan kulit rutin.',
                'when_to_see_a_doctor' => 'Kondisi ini harus selalu diperiksa dan ditangani oleh dokter kulit, karena merupakan prakanker.'
            ],
            'Benigntumors' => [
                'short_description' => 'Tumor kulit yang tidak bersifat kanker, seperti kista, tahi lalat, atau skin tag.',
                'main_recommendation' => 'Pantau setiap perubahan pada ukuran, bentuk, atau warna. Jaga area tersebut tetap bersih. Hindari memencet atau mencoba menghilangkannya sendiri.',
                'when_to_see_a_doctor' => 'Konsultasikan dengan dokter kulit untuk diagnosis pasti dan pertimbangan pengangkatan jika tumor mengganggu secara kosmetik atau fisik.'
            ],
            'Bullous' => [
                'short_description' => 'Penyakit kulit langka yang ditandai dengan pembentukan lepuh (bullae) besar yang berisi cairan.',
                'main_recommendation' => 'Hindari memecahkan lepuh. Jaga area kulit tetap bersih untuk mencegah infeksi. Perban lepuh dengan perban steril jika diperlukan.',
                'when_to_see_a_doctor' => 'Ini adalah kondisi serius yang memerlukan penanganan medis segera. Segera periksakan ke dokter kulit atau UGD.'
            ],
            'Candidiasis' => [
                'short_description' => 'Infeksi jamur yang disebabkan oleh Candida, seringkali terjadi di area kulit yang hangat dan lembap.',
                'main_recommendation' => 'Jaga area yang terinfeksi tetap kering dan bersih. Gunakan pakaian berbahan katun yang longgar. Aplikasikan krim antijamur topikal sesuai petunjuk.',
                'when_to_see_a_doctor' => 'Jika infeksi meluas, tidak merespon pengobatan di rumah, atau berulang, temui dokter untuk resep obat oral yang lebih kuat.'
            ],
            'DrugEruption' => [
                'short_description' => 'Ruam yang muncul sebagai reaksi alergi terhadap obat-obatan tertentu.',
                'main_recommendation' => 'Hentikan segera konsumsi obat yang dicurigai setelah berkonsultasi dengan dokter. Gunakan kompres dingin untuk meredakan gatal. Jangan garuk ruam.',
                'when_to_see_a_doctor' => 'Periksakan ke dokter untuk mengidentifikasi obat penyebab dan mendapatkan penanganan yang tepat, terutama jika disertai gejala sistemik seperti demam atau kesulitan bernapas.'
            ],
            'Eczema' => [
                'short_description' => 'Kondisi peradangan kulit yang menyebabkan kulit kering, gatal, kemerahan, dan pecah-pecah.',
                'main_recommendation' => 'Identifikasi dan hindari pemicu (seperti sabun keras atau alergen). Gunakan pelembap tebal dua kali sehari. Gunakan krim steroid topikal sesuai resep dokter.',
                'when_to_see_a_doctor' => 'Jika gejala parah atau tidak membaik dengan perawatan di rumah, konsultasikan dengan dokter kulit untuk perawatan jangka panjang.'
            ],
            'InfestationsBites' => [
                'short_description' => 'Reaksi kulit akibat gigitan serangga (misalnya nyamuk, kutu) atau infestasi parasit (misalnya kudis).',
                'main_recommendation' => 'Bersihkan area gigitan, gunakan es atau krim anti-gatal. Jika dicurigai kudis atau kutu, konsultasikan dengan dokter untuk resep obat.',
                'when_to_see_a_doctor' => 'Temui dokter jika gigitan menyebabkan reaksi alergi parah, infeksi, atau jika ada tanda-tanda infestasi yang persisten.'
            ],
            'Lichen' => [
                'short_description' => 'Ruam gatal, seringkali berwarna ungu, yang bisa muncul di kulit, rambut, atau kuku.',
                'main_recommendation' => 'Gunakan pelembap dan krim anti-gatal. Hindari menggaruk area yang gatal. Konsultasikan dengan dokter untuk diagnosis dan pengobatan yang tepat.',
                'when_to_see_a_doctor' => 'Penting untuk menemui dokter kulit untuk diagnosis yang akurat dan memulai terapi yang tepat, seperti krim steroid topikal.'
            ],
            'Lupus' => [
                'short_description' => 'Penyakit autoimun kronis yang bisa menyebabkan ruam kulit berbentuk kupu-kupu di wajah, serta gejala lain pada organ tubuh.',
                'main_recommendation' => 'Lindungi kulit dari sinar matahari dengan tabir surya dan pakaian. Konsultasi rutin dengan dokter reumatologi atau dokter kulit. Ikuti rencana perawatan yang direkomendasikan.',
                'when_to_see_a_doctor' => 'Penanganan lupus harus selalu di bawah pengawasan dokter spesialis. Jangan mencoba mengobati sendiri.'
            ],
            'Moles' => [
                'short_description' => 'Bintik coklat pada kulit yang terbentuk dari sel pigmen, biasanya tidak berbahaya.',
                'main_recommendation' => 'Periksa tahi lalat secara rutin. Gunakan aturan ABCDE untuk memantau perubahan (Asymmetry, Border, Color, Diameter, Evolving).',
                'when_to_see_a_doctor' => 'Segera periksakan ke dokter kulit jika tahi lalat mengalami perubahan, gatal, berdarah, atau memiliki batas yang tidak beraturan.'
            ],
            'Psoriasis' => [
                'short_description' => 'Kondisi autoimun kronis yang menyebabkan sel kulit tumbuh terlalu cepat, membentuk bercak merah, tebal, dan bersisik.',
                'main_recommendation' => 'Gunakan pelembap secara teratur. Hindari pemicu seperti stres. Konsultasikan dengan dokter untuk obat topikal, terapi cahaya, atau obat sistemik.',
                'when_to_see_a_doctor' => 'Psoriasis memerlukan diagnosis dan penanganan dari dokter kulit untuk mengelola gejalanya secara efektif.'
            ],
            'Rosacea' => [
                'short_description' => 'Kondisi kulit kronis yang menyebabkan kemerahan dan terkadang benjolan kecil berisi nanah, terutama di wajah.',
                'main_recommendation' => 'Hindari pemicu seperti makanan pedas, alkohol, dan paparan sinar matahari. Gunakan produk perawatan kulit yang lembut.',
                'when_to_see_a_doctor' => 'Temui dokter kulit untuk resep obat topikal atau oral yang dapat mengendalikan kemerahan dan benjolan.'
            ],
            'SeborrhKeratoses' => [
                'short_description' => 'Tumor kulit non-kanker yang tampak seperti benjolan, seringkali berwarna coklat tua dan bertekstur seperti lilin atau keropeng.',
                'main_recommendation' => 'Meskipun tidak berbahaya, konsultasikan dengan dokter kulit untuk memastikan diagnosis dan menimbang opsi pengangkatan jika mengganggu.',
                'when_to_see_a_doctor' => 'Selalu periksakan jika benjolan baru muncul atau berubah, karena bisa mirip dengan kanker kulit.'
            ],
            'SkinCancer' => [
                'short_description' => 'Pertumbuhan sel kulit yang tidak terkontrol, yang bisa menjadi ganas.',
                'main_recommendation' => 'Lakukan pemeriksaan kulit sendiri secara rutin dan perhatikan perubahan apa pun. Jaga diri dari paparan sinar UV.',
                'when_to_see_a_doctor' => 'Deteksi dini sangat penting. Jika Anda menemukan benjolan atau tahi lalat yang mencurigakan, segera temui dokter kulit atau onkolog.'
            ],
            'SunSunlightDamage' => [
                'short_description' => 'Kerusakan kulit akibat paparan sinar UV berlebihan, yang menyebabkan kerutan, bintik-bintik, dan peningkatan risiko kanker kulit.',
                'main_recommendation' => 'Gunakan tabir surya SPF 30+ setiap hari, bahkan saat cuaca mendung. Gunakan pakaian dan topi pelindung. Hindari berjemur di bawah sinar matahari pada jam-jam puncak.',
                'when_to_see_a_doctor' => 'Jika Anda memiliki bintik atau pertumbuhan kulit baru, segera periksakan ke dokter kulit.'
            ],
            'Tinea' => [
                'short_description' => 'Infeksi jamur yang sering disebut kurap, yang dapat menyerang berbagai area tubuh.',
                'main_recommendation' => 'Jaga kulit tetap bersih dan kering. Gunakan krim atau bubuk antijamur yang dijual bebas. Ganti pakaian dan kaus kaki setiap hari.',
                'when_to_see_a_doctor' => 'Jika infeksi tidak membaik dalam dua minggu atau meluas, temui dokter untuk resep obat yang lebih kuat.'
            ],
            'UnknownNormal' => [
                'short_description' => 'Kondisi kulit yang belum dapat diidentifikasi oleh sistem atau dianggap normal.',
                'main_recommendation' => 'Tetap amati kondisi kulit. Jika tidak ada gejala yang mengkhawatirkan, mungkin tidak perlu tindakan lebih lanjut.',
                'when_to_see_a_doctor' => 'Jika Anda merasa ragu atau khawatir, atau jika muncul gejala baru, konsultasikan dengan dokter kulit untuk konfirmasi.'
            ],
            'VascularTumors' => [
                'short_description' => 'Benjolan kulit yang terdiri dari pembuluh darah, seperti hemangioma atau angioma.',
                'main_recommendation' => 'Biasanya tidak memerlukan perawatan, tetapi perhatikan jika ada perubahan ukuran atau pendarahan.',
                'when_to_see_a_doctor' => 'Temui dokter untuk diagnosis dan menimbang opsi pengobatan jika tumor tumbuh cepat, berdarah, atau mengganggu secara kosmetik.'
            ],
            'Vasculitis' => [
                'short_description' => 'Peradangan pembuluh darah yang dapat menyebabkan ruam, bintik-bintik merah, dan nyeri sendi.',
                'main_recommendation' => 'Ikuti saran medis dari dokter. Vasculitis memerlukan penanganan medis untuk mencegah kerusakan organ.',
                'when_to_see_a_doctor' => 'Kondisi ini memerlukan diagnosis dan penanganan medis profesional. Segera periksakan ke dokter.'
            ],
            'Vitiligo' => [
                'short_description' => 'Penyakit kulit yang menyebabkan hilangnya pigmen pada kulit, menghasilkan bercak putih.',
                'main_recommendation' => 'Gunakan tabir surya untuk melindungi kulit yang tidak berpigmen. Pertimbangkan riasan kamuflase. Diskusikan opsi perawatan dengan dokter kulit.',
                'when_to_see_a_doctor' => 'Konsultasikan dengan dokter kulit untuk opsi pengobatan seperti terapi cahaya (fototerapi) atau obat-obatan.'
            ],
            'Warts' => [
                'short_description' => 'Benjolan kecil, bertekstur kasar yang disebabkan oleh virus Human Papillomavirus (HPV).',
                'main_recommendation' => 'Hindari menggaruk atau mencungkil kutil. Gunakan produk perawatan kutil yang dijual bebas seperti asam salisilat.',
                'when_to_see_a_doctor' => 'Jika kutil menyakitkan, menyebar, atau tidak hilang dengan perawatan di rumah, konsultasikan dengan dokter untuk opsi pengangkatan medis.'
            ]
        ];

        // Mencari data dengan mencocokkan kunci yang sudah dinormalisasi
        foreach ($allDetails as $detailKey => $detailValue) {
            if (strtolower(str_replace([' ', '_'], '', $detailKey)) === strtolower($key)) {
                return $detailValue;
            }
        }

        return null; // Return null jika tidak ditemukan
    }
}
