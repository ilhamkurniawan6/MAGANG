<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Semua halaman berupa view Blade di resources/views dan memakai URL bersih
| (tanpa .html). Gunakan route('nama') di Blade, atau '/path' di JavaScript.
| Autentikasi dilakukan di sisi klien (token Sanctum), lihat resources/js/auth.js.
|
*/

// Publik
Route::view('/', 'index')->name('home');
Route::view('/katalog', 'katalog')->name('katalog');
Route::view('/program', 'program')->name('program');
Route::view('/produk-detail', 'produk-detail')->name('produk-detail');
Route::view('/umkm-detail', 'umkm-detail')->name('umkm-detail');
Route::view('/login', 'login')->name('login');
Route::view('/register-umkm', 'register-umkm')->name('register-umkm');

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    Route::view('/verifikasi-umkm', 'admin.verifikasi-umkm')->name('verifikasi-umkm');
    Route::view('/moderasi-produk', 'admin.moderasi-produk')->name('moderasi-produk');
    Route::view('/skor-lestari', 'admin.skor-lestari')->name('skor-lestari');
    Route::view('/program', 'admin.program')->name('program');
    Route::view('/peluang-bisnis', 'admin.peluang-bisnis')->name('peluang-bisnis');
    Route::view('/wa-bot-simulator', 'admin.wa-bot-simulator')->name('wa-bot-simulator');
});

// Buyer
Route::prefix('buyer')->name('buyer.')->group(function () {
    Route::redirect('/', '/buyer/dashboard');
    Route::view('/dashboard', 'buyer.dashboard')->name('dashboard');
    Route::view('/peluang-bisnis', 'buyer.peluang-bisnis')->name('peluang-bisnis');
});

// UMKM
Route::prefix('umkm')->name('umkm.')->group(function () {
    Route::redirect('/', '/umkm/dashboard');
    Route::view('/dashboard', 'umkm.dashboard')->name('dashboard');
    Route::view('/profil', 'umkm.profil')->name('profil');
    Route::view('/produk', 'umkm.produk')->name('produk');
    Route::view('/program', 'umkm.program')->name('program');
    Route::view('/skor-lestari', 'umkm.skor-lestari')->name('skor-lestari');
    Route::view('/peluang-bisnis', 'umkm.peluang-bisnis')->name('peluang-bisnis');
});

// Kompatibilitas: bookmark / link lama berakhiran .html dialihkan ke URL bersih.
Route::get('/{path}.html', function (string $path) {
    $target = $path === 'index' ? '/' : '/'.$path;
    $query = request()->getQueryString();

    return redirect($target.($query ? '?'.$query : ''), 301);
})->where('path', '[A-Za-z0-9\-\/]+');
