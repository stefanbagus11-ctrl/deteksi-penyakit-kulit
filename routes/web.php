<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DeteksiController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\TipsController;



Route::get('/', function () {
     return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Halaman Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard'); 

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

Route::get('/deteksi', [DeteksiController::class, 'index'])->name('deteksi');
Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
Route::get('/tips', [TipsController::class, 'index'])->name('tips');

// Proses deteksi (sementara kosong, nanti bisa isi logic AI kamu)
Route::post('/deteksi', function () {
    // logic upload & analisis AI nanti masuk sini
})->name('deteksi.process');


require __DIR__.'/auth.php';
