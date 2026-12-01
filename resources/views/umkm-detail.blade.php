@extends('layouts.public')

@section('title', 'Profil UMKM Binaan - KADIN Digital Hub')

@section('nav_action')
      <div class="d-flex align-items-center gap-2 ms-auto">
        <a href="{{ route('katalog') }}" class="btn btn-sm btn-kadin-outline"><i class="bi bi-arrow-left"></i> Katalog Produk</a>
      </div>
@endsection

@section('content')
  <!-- Profil UMKM Header -->
  <section class="py-5 bg-light border-bottom">
    <div class="container" id="umkmProfileHeader">
      <div class="row align-items-center g-4">
        <div class="col-auto">
          <div class="rounded-4 bg-navy text-white d-flex align-items-center justify-content-center fw-bold fs-1" style="width: 90px; height: 90px; background-color: var(--kadin-navy);" id="umkmLogo">
            U
          </div>
        </div>
        <div class="col">
          <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <h1 class="h3 fw-bold text-navy mb-0" id="umkmNamaUsaha">Memuat profil...</h1>
            <span class="badge-status status-verified"><i class="bi bi-patch-check-fill"></i> Terverifikasi KADIN</span>
            <span id="badgeSkorLestari"></span>
          </div>
          <div class="text-secondary small mb-2" id="umkmKategoriDeskripsi">-</div>
          <div class="d-flex flex-wrap gap-2 mb-3" id="tagsRamahLingkungan"></div>
          <div class="d-flex flex-wrap gap-3 small text-muted">
            <span><i class="bi bi-geo-alt-fill text-danger me-1"></i> <span id="umkmAlamat">-</span></span>
            <span><i class="bi bi-telephone-fill text-success me-1"></i> <span id="umkmKontak">-</span></span>
            <span><i class="bi bi-envelope-fill text-primary me-1"></i> <span id="umkmEmail">-</span></span>
          </div>
        </div>
        <div class="col-lg-auto">
          <a href="#" id="waDirectBtn" target="_blank" class="btn btn-success px-4 py-2 d-inline-flex align-items-center gap-2">
            <i class="bi bi-whatsapp"></i> Hubungi Pemilik Usaha
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Tentang Usaha & Produk Binaan -->
  <main class="py-5">
    <div class="container">
      <div class="row g-4">

        <div class="col-lg-4">
          <div class="card-clean p-4 mb-4">
            <h5 class="fw-bold text-navy mb-3">Tentang Usaha</h5>
            <p class="text-secondary small mb-0" id="umkmDeskripsi" style="white-space: pre-line;">-</p>
          </div>

          <div class="card-clean p-4 mb-4 border border-warning border-opacity-50">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h6 class="fw-bold text-navy mb-0"><i class="bi bi-tree-fill text-success me-1"></i> Skor KADIN Lestari</h6>
              <span id="skorAngkaBadge" class="fw-bold text-navy">-</span>
            </div>
            <p class="small text-secondary mb-3">Indeks keberlanjutan berbasis pertumbuhan usaha, intensitas pendampingan kurator, dan praktik ramah lingkungan.</p>
            <div id="skorLestariDetailBox"></div>
          </div>

          <div class="card-clean p-4 bg-light">
            <h6 class="fw-bold text-navy mb-2"><i class="bi bi-shield-lock-fill text-warning me-1"></i> Verifikasi KADIN Hub</h6>
            <p class="small text-muted mb-0">
              Profil ini telah divalidasi keabsahannya oleh KADIN Kota Yogyakarta. Transaksi didukung komunikasi langsung via kontak resmi.
            </p>
          </div>
        </div>

        <div class="col-lg-8">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="h5 fw-bold text-navy mb-0">Daftar Produk Terkurasi (<span id="produkCount">0</span>)</h4>
          </div>

          <div class="row g-4" id="produkUmkmGrid">
            <div class="col-12 text-center py-5">
              <div class="spinner-border text-navy" role="status"></div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </main>
@endsection

@push('scripts')
  @vite('resources/js/pages/umkm-detail.js')
@endpush
