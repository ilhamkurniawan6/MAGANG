@extends('layouts.public')

@section('title', 'KADIN Digital Hub - Berdayakan UMKM Binaan Kota Yogyakarta')
@section('description', 'Platform resmi KADIN Kota Yogyakarta untuk kurasi, pembinaan, dan etalase digital produk unggulan UMKM binaan.')

@section('content')
  <!-- Hero Section -->
  <section class="py-5" style="background: linear-gradient(135deg, #0B2545 0%, #133E6D 100%); color: #FFFFFF;">
    <div class="container py-4">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 border border-white border-opacity-20 text-warning mb-3" style="font-size: 0.85rem;">
            <i class="bi bi-patch-check-fill"></i> Platform Resmi KADIN Kota Yogyakarta
          </div>
          <h1 class="display-5 fw-bold text-white mb-3">
            Pusat Kurasi & Etalase Digital Produk Unggulan UMKM Binaan
          </h1>
          <p class="lead text-light text-opacity-75 mb-4" style="font-size: 1.05rem;">
            Menghubungkan pelaku usaha mikro, kecil, dan menengah dengan pasar yang lebih luas melalui proses verifikasi resmi dan jaminan mutu dari KADIN.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('katalog') }}" class="btn btn-kadin-gold px-4 py-2">
              <i class="bi bi-grid me-2"></i> Jelajahi Katalog Produk
            </a>
            <a href="{{ route('register-umkm') }}" class="btn btn-outline-light px-4 py-2">
              <i class="bi bi-building me-2"></i> Daftarkan Usaha Anda
            </a>
          </div>
        </div>
        <div class="col-lg-5 text-center">
          <div class="p-4 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-20 backdrop-blur">
            <div class="row g-3">
              <div class="col-6">
                <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10 text-center">
                  <h3 class="fw-bold text-warning mb-1" id="statUmkmCount">-</h3>
                  <small class="text-light text-opacity-75">UMKM Terverifikasi</small>
                </div>
              </div>
              <div class="col-6">
                <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10 text-center">
                  <h3 class="fw-bold text-warning mb-1" id="statProdukCount">-</h3>
                  <small class="text-light text-opacity-75">Produk Terkurasi</small>
                </div>
              </div>
              <div class="col-12 mt-3">
                <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10 text-start">
                  <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-shield-check text-warning fs-4"></i>
                    <h6 class="text-white mb-0 fw-bold">Standar Kurasi Resmi</h6>
                  </div>
                  <p class="small text-light text-opacity-75 mb-0">
                    Setiap produk yang tayang telah diverifikasi legalitas dan kualitasnya oleh tim kurator KADIN.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Kategori Unggulan Section -->
  <section class="py-5 bg-light border-bottom">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
          <small class="text-warning fw-bold text-uppercase" style="letter-spacing: 0.1em;">Kategori Pilihan</small>
          <h2 class="h3 fw-bold text-navy mb-0">Sektor Industri Binaan</h2>
        </div>
        <a href="{{ route('katalog') }}" class="btn btn-sm btn-kadin-outline">Lihat Semua Kategori <i class="bi bi-arrow-right"></i></a>
      </div>
      <div class="row g-3" id="kategoriList">
        <div class="col-12 text-center py-4">
          <div class="spinner-border text-navy" role="status"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Produk Unggulan Section -->
  <section class="py-5">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
          <small class="text-warning fw-bold text-uppercase" style="letter-spacing: 0.1em;">Katalog Terbaru</small>
          <h2 class="h3 fw-bold text-navy mb-0">Produk Terkurasi Siap Transaksi</h2>
        </div>
        <a href="{{ route('katalog') }}" class="btn btn-sm btn-kadin-outline">Lihat Semua Produk <i class="bi bi-arrow-right"></i></a>
      </div>

      <div class="row g-4" id="produkTerbaruList">
        <div class="col-12 text-center py-5">
          <div class="spinner-border text-navy" role="status"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Tentang & Alur Onboarding Section -->
  <section class="py-5 bg-light border-top border-bottom" id="tentang">
    <div class="container">
      <div class="text-center max-w-700 mx-auto mb-5" style="max-width: 680px;">
        <small class="text-warning fw-bold text-uppercase" style="letter-spacing: 0.1em;">Alur KADIN Hub</small>
        <h2 class="h3 fw-bold text-navy">Bagaimana UMKM Bergabung?</h2>
        <p class="text-secondary">Proses terstruktur untuk memastikan mutu dan kredibilitas setiap mitra binaan KADIN.</p>
      </div>

      <div class="row g-4">
        <div class="col-md-3">
          <div class="card-clean p-4 h-100 text-center">
            <div class="rounded-circle bg-navy text-white d-inline-flex align-items-center justify-content-center mb-3 fw-bold fs-5" style="width: 48px; height: 48px; background-color: var(--kadin-navy);">1</div>
            <h5 class="fw-bold mb-2">Registrasi Mandiri</h5>
            <p class="small text-secondary mb-0">UMKM mendaftar akun dan memasukkan informasi legalitas dasar usaha.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-clean p-4 h-100 text-center">
            <div class="rounded-circle bg-navy text-white d-inline-flex align-items-center justify-content-center mb-3 fw-bold fs-5" style="width: 48px; height: 48px; background-color: var(--kadin-navy);">2</div>
            <h5 class="fw-bold mb-2">Verifikasi KADIN</h5>
            <p class="small text-secondary mb-0">Tim Administrator KADIN memverifikasi keabsahan data profil UMKM.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-clean p-4 h-100 text-center">
            <div class="rounded-circle bg-navy text-white d-inline-flex align-items-center justify-content-center mb-3 fw-bold fs-5" style="width: 48px; height: 48px; background-color: var(--kadin-navy);">3</div>
            <h5 class="fw-bold mb-2">Upload & Moderasi</h5>
            <p class="small text-secondary mb-0">UMKM mengunggah katalog produk yang kemudian dikurasi oleh admin.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-clean p-4 h-100 text-center">
            <div class="rounded-circle bg-warning text-dark d-inline-flex align-items-center justify-content-center mb-3 fw-bold fs-5" style="width: 48px; height: 48px;">4</div>
            <h5 class="fw-bold mb-2">Etalase Publik</h5>
            <p class="small text-secondary mb-0">Produk yang disetujui tayang resmi di etalase dan dapat dihubungi langsung via WhatsApp.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
@endsection

@section('footer')
  <footer class="public-footer">
    <div class="container">
      <div class="row g-4 mb-4">
        <div class="col-lg-5">
          <h5 class="text-white fw-bold mb-3">KADIN Kota Yogyakarta</h5>
          <p class="small text-light text-opacity-75 mb-3">
            Kamar Dagang dan Industri Indonesia (KADIN) Kota Yogyakarta berkomitmen memberdayakan potensi ekonomi lokal melalui akselerasi digital dan standardisasi produk UMKM.
          </p>
          <div class="text-light text-opacity-50 small">
            <i class="bi bi-geo-alt me-1"></i> Kota Yogyakarta, D.I. Yogyakarta
          </div>
        </div>
        <div class="col-lg-3 col-6">
          <h6 class="text-white fw-semibold mb-3">Navigasi</h6>
          <ul class="list-unstyled small">
            <li class="mb-2"><a href="{{ route('home') }}" class="text-light text-opacity-75 text-decoration-none">Beranda</a></li>
            <li class="mb-2"><a href="{{ route('katalog') }}" class="text-light text-opacity-75 text-decoration-none">Katalog Produk</a></li>
            <li class="mb-2"><a href="{{ route('register-umkm') }}" class="text-light text-opacity-75 text-decoration-none">Pendaftaran UMKM</a></li>
            <li class="mb-2"><a href="{{ route('login') }}" class="text-light text-opacity-75 text-decoration-none">Masuk Sistem</a></li>
          </ul>
        </div>
        <div class="col-lg-4 col-6">
          <h6 class="text-white fw-semibold mb-3">Fase & Inisiatif</h6>
          <p class="small text-light text-opacity-75 mb-2">
            <strong>Fase 1:</strong> Fondasi KADIN Hub & Kurasi Produk.
          </p>
          <p class="small text-light text-opacity-50">
            Fase 2 (Skor KADIN Lestari, Program Pembinaan) & Fase 3 (Integrasi AI/WA Bot) segera hadir.
          </p>
        </div>
      </div>
      <div class="pt-3 border-top border-white border-opacity-10 text-center small text-light text-opacity-50">
        &copy; 2026 KADIN Kota Yogyakarta. Hak Cipta Dilindungi.
      </div>
    </div>
  </footer>
@endsection

@push('scripts')
  @vite('resources/js/pages/index.js')
@endpush
