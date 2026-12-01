@extends('layouts.dashboard', ['role' => 'buyer', 'active' => 'dashboard', 'title' => 'Dashboard Buyer'])

@section('title', 'Dashboard Mitra & Buyer - KADIN Digital Hub')

@section('content')

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Portal Pengadaan & Mitra Buyer</h1>
            <p class="text-secondary small mb-0">Kelola permintaan pengadaan (RFQ) dan temukan UMKM binaan KADIN yang siap memasok kebutuhan Anda.</p>
          </div>
          <div>
            <a href="{{ route('buyer.peluang-bisnis') }}" class="btn btn-kadin-gold btn-sm d-flex align-items-center gap-1">
              <i class="bi bi-plus-circle"></i> Buat RFQ Baru
            </a>
          </div>
        </div>

        <div class="alert alert-info d-flex align-items-center gap-3 mb-4 shadow-xs" role="alert">
          <i class="bi bi-patch-check-fill text-info fs-3"></i>
          <div>
            <strong>Selamat Datang di Portal Mitra KADIN!</strong>
            <p class="mb-0 small text-secondary">Akses katalog produk UMKM binaan Kota Yogyakarta terkurasi dan terbitkan kebutuhan pengadaan (RFQ) langsung ke pelaku usaha lokal.</p>
          </div>
        </div>

        <!-- Metric Stat Cards -->
        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold">Total RFQ Dipublikasikan</span>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-file-earmark-text-fill"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-1" id="statTotalRfq">0</h3>
              <span class="small text-muted">Kebutuhan pengadaan Anda</span>
            </div>
          </div>

          <div class="col-md-4">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold">RFQ Masih Terbuka</span>
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-broadcast"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-1" id="statOpenRfq">0</h3>
              <span class="small text-muted">Sedang menerima penawaran</span>
            </div>
          </div>

          <div class="col-md-4">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold">Total Respon UMKM</span>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-people-fill"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-1" id="statTotalMinat">0</h3>
              <span class="small text-muted">Pernyataan minat masuk</span>
            </div>
          </div>
        </div>

        <!-- Quick Navigation / Action Grid -->
        <div class="row g-4 mb-4">
          <div class="col-lg-8">
            <div class="card-clean p-4 h-100">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-navy mb-0" style="font-size: 1rem;"><i class="bi bi-clock-history text-warning me-1"></i> RFQ Terbaru Anda</h5>
                <a href="{{ route('buyer.peluang-bisnis') }}" class="btn btn-sm btn-kadin-outline py-1 px-2" style="font-size: 0.8rem;">Kelola Semua</a>
              </div>
              <div class="table-responsive-clean">
                <table class="table-clean">
                  <thead>
                    <tr>
                      <th>Judul Pengadaan</th>
                      <th>Kategori Target</th>
                      <th>Peminat</th>
                      <th class="text-end">Status</th>
                    </tr>
                  </thead>
                  <tbody id="recentRfqTableBody">
                    <tr><td colspan="4" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-navy"></div></td></tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="card-clean p-4 h-100 bg-light">
              <h5 class="fw-bold text-navy mb-2" style="font-size: 1rem;"><i class="bi bi-grid-fill text-warning me-1"></i> Jelajahi Ekosistem</h5>
              <p class="small text-secondary mb-3">Temukan UMKM terbaik dengan indeks keberlanjutan terverifikasi:</p>
              
              <div class="d-flex flex-column gap-2">
                <a href="{{ route('katalog') }}" class="p-3 bg-white rounded-3 border text-decoration-none text-dark d-flex align-items-center justify-content-between shadow-xs">
                  <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 d-flex"><i class="bi bi-shop fs-5"></i></div>
                    <div>
                      <div class="fw-bold text-navy" style="font-size: 0.9rem;">Katalog Produk UMKM</div>
                      <small class="text-muted" style="font-size: 0.78rem;">Jelajahi produk lokal siap kirim</small>
                    </div>
                  </div>
                  <i class="bi bi-chevron-right text-muted"></i>
                </a>

                <a href="{{ route('program') }}" class="p-3 bg-white rounded-3 border text-decoration-none text-dark d-flex align-items-center justify-content-between shadow-xs">
                  <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success p-2 d-flex"><i class="bi bi-award fs-5"></i></div>
                    <div>
                      <div class="fw-bold text-navy" style="font-size: 0.9rem;">Program & CSR KADIN</div>
                      <small class="text-muted" style="font-size: 0.78rem;">Kolaborasi pembinaan berkelanjutan</small>
                    </div>
                  </div>
                  <i class="bi bi-chevron-right text-muted"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
@endsection

@push('scripts')
  @vite('resources/js/pages/buyer/dashboard.js')
@endpush
