@extends('layouts.app')

@section('body_attrs')@hasSection('body_class') class="@yield('body_class')"@endif @endsection

@section('body')
  <nav class="navbar navbar-expand-lg public-navbar sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
        <img src="{{ asset('images/logo.png') }}" alt="Logo KADIN" style="height: 38px; width: auto; object-fit: contain;">
        <div>
          <div class="fw-bold text-navy lh-1" style="font-size: 1.2rem; color: var(--kadin-navy);">KADIN DIGITAL HUB</div>
          <small class="text-secondary" style="font-size: 0.72rem; letter-spacing: 0.05em;">KOTA YOGYAKARTA</small>
        </div>
      </a>
      @hasSection('nav_action')
        @yield('nav_action')
      @else
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarContent">
          <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Beranda</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('katalog') ? 'active fw-semibold' : '' }}" href="{{ route('katalog') }}">Katalog Produk</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('program') ? 'active fw-semibold' : '' }}" href="{{ route('program') }}">Program &amp; Pembinaan</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang Hub</a></li>
          </ul>
          <div class="d-flex align-items-center gap-2" id="authNavButtons">
            <a href="{{ route('login') }}" class="btn btn-kadin-outline btn-sm px-3">Masuk</a>
            <a href="{{ route('register-umkm') }}" class="btn btn-kadin-gold btn-sm px-3">Daftar UMKM</a>
          </div>
        </div>
      @endif
    </div>
  </nav>

@yield('content')

  @hasSection('footer')
    @yield('footer')
  @else
  <footer class="public-footer">
    <div class="container text-center small text-light text-opacity-50">
      &copy; 2026 KADIN Kota Yogyakarta. Hak Cipta Dilindungi.
    </div>
  </footer>
  @endif
@endsection
