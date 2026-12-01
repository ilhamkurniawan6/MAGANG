<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
<<<<<<< HEAD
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
=======
| Setiap halaman berada di resources/views/*.blade.php.
| Setiap halaman bisa diakses lewat URL bersih (/katalog) maupun URL lama
| berakhiran .html (/katalog.html), karena link di HTML & JS masih memakai .html.
|
*/

Route::get('/', fn () => view('index'));

// uri => nama view
$halaman = [
    // Publik
    'index' => 'index',
    'katalog' => 'katalog',
    'login' => 'login',
    'register-umkm' => 'register-umkm',
    'program' => 'program',
    'produk-detail' => 'produk-detail',
    'umkm-detail' => 'umkm-detail',

    // Admin
    'admin/dashboard' => 'admin.dashboard',
    'admin/moderasi-produk' => 'admin.moderasi-produk',
    'admin/peluang-bisnis' => 'admin.peluang-bisnis',
    'admin/program' => 'admin.program',
    'admin/skor-lestari' => 'admin.skor-lestari',
    'admin/verifikasi-umkm' => 'admin.verifikasi-umkm',
    'admin/wa-bot-simulator' => 'admin.wa-bot-simulator',

    // Buyer
    'buyer/dashboard' => 'buyer.dashboard',
    'buyer/peluang-bisnis' => 'buyer.peluang-bisnis',

    // UMKM
    'umkm/dashboard' => 'umkm.dashboard',
    'umkm/produk' => 'umkm.produk',
    'umkm/profil' => 'umkm.profil',
    'umkm/program' => 'umkm.program',
    'umkm/skor-lestari' => 'umkm.skor-lestari',
    'umkm/peluang-bisnis' => 'umkm.peluang-bisnis',
];

foreach ($halaman as $uri => $view) {
    Route::view($uri, $view);
    Route::view($uri.'.html', $view);
}

// Pintasan ke dashboard tiap peran
Route::redirect('/admin', '/admin/dashboard.html');
Route::redirect('/buyer', '/buyer/dashboard.html');
Route::redirect('/umkm', '/umkm/dashboard.html');
>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f
