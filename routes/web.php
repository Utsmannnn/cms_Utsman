<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrontController; // Sudah diperbaiki dari Controller menjadi Controllers
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backoffice\SeminarController;

// Masukkan ke dalam grup middleware auth jika ingin halamannya terkunci hanya untuk admin
// ... (kode sebelumnya tetap)

Route::middleware(['auth'])->group(function () {
    Route::resource('/backoffice/seminars', SeminarController::class);
    
    // Tambahkan ini agar rute admin terproteksi dan sesuai dengan file views yang kita buat
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

// ... (kode lainnya tetap)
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

// 1. Jalur Rute Halaman Beranda Utama (Menggunakan sistem Controller agar rapi dan tidak bentrok)
Route::get('/', function () {
    return view('beranda');
})->name('index');

// 2. Jalur Rute Halaman Eksplorasi Kejuaraan
Route::get('/kejuaraan', function () {
    return view('kejuaraan');
});

// 3. Jalur Rute Halaman Formulir Pendaftaran
Route::get('/pendaftaran', function () {
    return view('pendaftaran');
});

// 4. Jalur Rute Halaman Profil Tentang Fakultas
Route::get('/tentang', function () {
    return view('tentang');
});

// 5. Jalur Rute Halaman Pusat Informasi & FAQ
Route::get('/informasi', function () {
    return view('informasi');
});

// 6. Jalur Rute Halaman Hubungi Kontak & Peta
Route::get('/kontak', function () {
    return view('kontak');
});


/* ==========================================================================
   SISTEM OTENTIKASI BAWAAN (JANGAN DIHAPUS - TETAP DIPERTAHANKAN)
   ========================================================================== */

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } else {
        return redirect()->route('index'); // 'index' adalah nama rute halaman Beranda Anda
    }
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';