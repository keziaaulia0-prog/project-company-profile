<?php

use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Website (publik)
|--------------------------------------------------------------------------
*/
Route::get('/', [LayananController::class, 'beranda'])->name('beranda');
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{artikel}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/galeri', [HalamanController::class, 'galeri'])->name('galeri');
Route::get('/tentang-kami', [HalamanController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [HalamanController::class, 'kontak'])->name('kontak');

/*
|--------------------------------------------------------------------------
| Login & Logout (manual, pakai session)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.process')->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Halaman Admin (dilindungi middleware auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Report PDF (harus di atas resource supaya tidak dianggap {layanan})
    Route::get('layanan/pdf', [AdminLayananController::class, 'exportPdf'])->name('layanan.pdf');

    Route::resource('layanan', AdminLayananController::class)
        ->parameters(['layanan' => 'layanan'])->except('show');
    Route::resource('artikel', ArtikelController::class)
        ->parameters(['artikel' => 'artikel'])->except('show');
    Route::resource('galeri', GaleriController::class)
        ->parameters(['galeri' => 'galeri'])->except('show');

    Route::get('profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');
});
