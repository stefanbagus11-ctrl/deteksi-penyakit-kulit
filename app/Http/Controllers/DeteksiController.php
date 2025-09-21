<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DeteksiController extends Controller
{
    public function index()
    {
        return view('deteksi'); // Pastikan ada view 'deteksi.blade.php'
    }
}
