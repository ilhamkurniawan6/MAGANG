<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Setiap halaman berada di resources/views/*.blade.php dan menggunakan
| URL bersih tanpa ekstensi .html. URL lama berakhiran .html diarahkan
| (redirect) ke URL bersih agar seluruh navigasi tetap melalui Blade.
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
    'admin/buyers' => 'admin.buyers',
    'admin/moderasi-produk' => 'admin.moderasi-produk',
    'admin/peluang-bisnis' => 'admin.peluang-bisnis',
    'admin/program' => 'admin.program',
    'admin/skor-lestari' => 'admin.skor-lestari',
    'admin/verifikasi-umkm' => 'admin.verifikasi-umkm',
    'admin/foto-kegiatan' => 'admin.foto-kegiatan',
    // 'admin/wa-bot-simulator' => 'admin.wa-bot-simulator',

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

    // Redirect URL lama berakhiran .html ke URL bersih sambil mempertahankan query string
    Route::get($uri.'.html', function (Request $request) use ($uri) {
        $target = $uri === 'index' ? '/' : '/'.$uri;
        $query = $request->getQueryString();

        return redirect($query ? "{$target}?{$query}" : $target);
    });
}

Route::view('/buyer/set-password', 'buyer.set-password')->name('buyer.password.setup');

// Pintasan ke dashboard tiap peran
Route::redirect('/admin', '/admin/dashboard');
Route::redirect('/buyer', '/buyer/dashboard');
Route::redirect('/umkm', '/umkm/dashboard');
