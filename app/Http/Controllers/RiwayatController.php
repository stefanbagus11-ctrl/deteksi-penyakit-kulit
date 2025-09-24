<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    /**
     * Menampilkan halaman riwayat dengan data.
     */
    public function index(): View
    {
        $riwayatData = [];

        // Mengirim data ke view 'riwayat'
        return view('riwayat', ['riwayatData' => $riwayatData]);
    }
}

