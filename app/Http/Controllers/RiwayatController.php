<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    /**
     * Menampilkan halaman riwayat deteksi.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Data dummy untuk riwayat deteksi.
        // Untuk sementara, kita letakkan data di sini.
        // Nantinya, Anda akan mengganti bagian ini dengan query ke database,
        // contoh: $riwayatData = Riwayat::where('user_id', auth()->id())->latest()->get();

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

        // Mengirim data ke view 'riwayat'
        return view('riwayat', ['riwayatData' => $riwayatData]);
    }
}

