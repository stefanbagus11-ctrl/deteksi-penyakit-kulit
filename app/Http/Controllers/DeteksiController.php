<?php

namespace App\Http\Controllers;

use App\Models\Detection; // Pastikan Anda mengimpor model Detection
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
        // Gunakan view deteksi yang sudah Anda buat
        return view('deteksi');
    }

    /**
     * Memproses gambar yang diunggah, memanggil AI, dan menyimpan hasilnya.
     */
    public function process(Request $request)
    {
        // 1. Validasi request untuk memastikan ada file gambar
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:5120', // Maksimal 5MB
        ]);

        try {
            $image = $request->file('image');

            // 2. Kirim gambar ke API Python untuk dianalisis
            $response = Http::timeout(60) // Beri waktu 60 detik untuk proses AI
                ->attach('image', file_get_contents($image), $image->getClientOriginalName())
                ->post('http://127.0.0.1:5000/predict');

            // 3. Tangani jika API Python mengembalikan error
            if ($response->failed()) {
                $error = $response->json()['error'] ?? 'Gagal terhubung ke server AI.';
                return back()->with('error', 'Terjadi kesalahan: ' . $error)->withInput();
            }

            $result = $response->json();

            // 4. Simpan gambar ke storage Laravel di folder 'public/detections'
            $path = $image->store('detections', 'public');

            // 5. Simpan semua informasi ke database menggunakan model Detection
            $detection = Detection::create([
                'user_id'    => Auth::id(),
                'image_path' => $path,
                'prediction' => $result['prediction'],
                'confidence' => $result['confidence'],
            ]);

            // 6. Arahkan pengguna ke halaman hasil yang baru dengan membawa ID deteksi
            return redirect()->route('deteksi.hasil', ['detection' => $detection->id]);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            // Tangani error jika Laravel tidak bisa terhubung ke server Python sama sekali
            return back()->with('error', 'Tidak dapat terhubung ke server analisis. Pastikan server Python sudah berjalan.')->withInput();
        } catch (\Exception $e) {
            // Tangani error umum lainnya
            return back()->with('error', 'Terjadi kesalahan tak terduga: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan halaman hasil deteksi dari database.
     */
    public function showResult(Detection $detection): View
    {
        // Fitur keamanan untuk memastikan pengguna hanya bisa melihat hasil miliknya
        if ($detection->user_id !== Auth::id()) {
            abort(403, 'AKSES DITOLAK');
        }

        // Kirim data deteksi (sebagai objek) ke view 'hasil-deteksi'
        return view('hasil-deteksi', ['result' => $detection]);
    }
}
