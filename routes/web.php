<?php

use App\Http\Controllers\LayananController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LayananController::class, 'beranda'])->name('beranda');

Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');

Route::view('/tentang-kami', 'tentang')->name('tentang');

Route::view('/kontak', 'kontak')->name('kontak');