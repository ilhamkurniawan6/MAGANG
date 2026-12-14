<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicViewsConsistencyTest extends TestCase
{
    public function test_semua_halaman_publik_memakai_navbar_footer_dan_favicon_seragam(): void
    {
        $publicRoutes = [
            '/',
            '/katalog',
            '/program',
            '/produk-detail',
            '/umkm-detail',
            '/login',
            '/register-umkm',
        ];

        foreach ($publicRoutes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('<link rel="icon" type="image/jpeg" href="/images/logo-kadin.jpg">', false);
            $response->assertSee('href="/program"', false);
            $response->assertSee('id="authNavButtons"', false);
            $response->assertSee('class="public-footer"', false);
            $response->assertSee('Layanan Platform', false);
        }
    }

    public function test_halaman_produk_dan_dashboard_memiliki_favicon_dan_fallback_gambar(): void
    {
        $viewsWithFallback = [
            '/' => 'renderProductImage',
            '/katalog' => 'renderProductImage',
            '/produk-detail' => 'onerror="ui.handleImageError(this)"',
            '/umkm-detail' => 'renderProductImage',
            '/admin/moderasi-produk' => 'renderProductImage',
            '/umkm/produk' => 'renderProductImage',
            '/umkm/dashboard' => 'renderProductImage',
        ];

        foreach ($viewsWithFallback as $uri => $marker) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('<link rel="icon" type="image/jpeg" href="/images/logo-kadin.jpg">', false);
            $response->assertSee($marker, false);
        }
    }
}
