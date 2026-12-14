@php
  $activeNav = $activeNav ?? '';
  $tentangHref = $activeNav === 'beranda' ? '#tentang' : '/#tentang';
@endphp
<nav class="navbar navbar-expand-lg public-navbar sticky-top" aria-label="Navigasi utama">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="/">
      <img src="/images/logo-kadin.jpg" alt="Logo KADIN Kota Yogyakarta" width="42" height="42" class="flex-shrink-0" style="width: 42px; height: 42px; object-fit: contain;">
      <div>
        <div class="fw-bold text-navy lh-1" style="font-size: 1.2rem; color: var(--kadin-navy);">KADIN DIGITAL HUB</div>
        <small class="text-secondary" style="font-size: 0.72rem; letter-spacing: 0.05em;">KOTA YOGYAKARTA</small>
      </div>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Buka menu navigasi">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link {{ $activeNav === 'beranda' ? 'active fw-semibold' : '' }}" href="/" @if($activeNav === 'beranda') aria-current="page" @endif>Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ $activeNav === 'katalog' ? 'active fw-semibold' : '' }}" href="/katalog" @if($activeNav === 'katalog') aria-current="page" @endif>Katalog Produk</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ $activeNav === 'program' ? 'active fw-semibold' : '' }}" href="/program" @if($activeNav === 'program') aria-current="page" @endif>Program & Pembinaan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ $tentangHref }}">Tentang Hub</a>
        </li>
      </ul>
      <div class="d-flex align-items-center gap-2 flex-wrap" id="authNavButtons">
        <a href="/login" class="btn btn-kadin-outline btn-sm px-3 {{ $activeNav === 'login' ? 'active' : '' }}">Masuk</a>
        <a href="/register-umkm" class="btn btn-kadin-gold btn-sm px-3 {{ $activeNav === 'register' ? 'active' : '' }}">Daftar UMKM</a>
      </div>
    </div>
  </div>
</nav>
