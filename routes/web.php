<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DeteksiController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\TipsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Halaman Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::middleware('auth')->group(function () {
    // Rute Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- RUTE DETEKSI YANG DIPERBARUI ---
    // Rute ini menangani pengiriman form upload gambar
    Route::post('/deteksi', [DeteksiController::class, 'process'])->name('deteksi.process');
    // Rute ini menampilkan halaman hasil setelah proses selesai
    Route::get('/deteksi/hasil/{detection}', [DeteksiController::class, 'showResult'])->name('deteksi.hasil');
});

// Rute Logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/dashboard');
})->name('logout');


// Rute halaman publik
Route::get('/deteksi', [DeteksiController::class, 'index'])->name('deteksi');
Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
Route::get('/tips', [TipsController::class, 'index'])->name('tips');


require __DIR__.'/auth.php';

