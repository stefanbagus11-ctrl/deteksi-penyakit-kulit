<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DeteksiController extends Controller
{
    /**
     * Menampilkan halaman form deteksi.
     */
    public function index(): View
    {
        return view('deteksi');
    }

    /**
     * Memproses gambar yang diunggah dan menampilkan hasilnya.
     */
    public function process(Request $request): View | RedirectResponse
    {
        // 1. Validasi request untuk memastikan ada file gambar
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // 2. Tentukan URL API Python (gunakan variabel environment untuk produksi)
        $pythonApiUrl = env('PYTHON_API_URL', 'http://127.0.0.1:5000/predict');

        try {
            // 3. Kirim gambar ke API Python menggunakan Laravel HTTP Client
            $response = Http::timeout(30) // Set timeout 30 detik
                ->attach(
                    'image', // 'key' ini harus sama dengan yang diharapkan Flask: request.files['image']
                    file_get_contents($request->file('image')->getPathname()),
                    $request->file('image')->getClientOriginalName()
                )
                ->post($pythonApiUrl);

            // 4. Periksa apakah request ke API berhasil
            if ($response->successful()) {
                // Decode hasil JSON dari API
                $resultData = $response->json();

                // Simpan gambar yang diunggah sementara untuk ditampilkan di halaman hasil
                $imagePath = $request->file('image')->store('temp-detections', 'public');

                // Tampilkan view hasil deteksi dengan data dari API
                return view('hasil-deteksi', [
                    'result' => $resultData,
                    'image_path' => $imagePath,
                ]);
            } else {
                // Jika API mengembalikan error (misal: 500, 400)
                $errorMessage = $response->json()['error'] ?? 'Gagal berkomunikasi dengan layanan AI.';
                return back()->with('error', $errorMessage);
            }

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            // Jika API Python tidak berjalan atau tidak bisa dijangkau
            return back()->with('error', 'Tidak dapat terhubung ke layanan analisis AI. Pastikan layanan sedang berjalan.');
        }
    }
}

