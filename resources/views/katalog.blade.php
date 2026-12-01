@extends('layouts.public')

@section('title', 'Katalog Produk UMKM - KADIN Digital Hub')
@section('description', 'Jelajahi produk-produk unggulan terkurasi dari UMKM Binaan KADIN Kota Yogyakarta.')

@section('content')
  <!-- Page Header -->
  <header class="py-4 bg-light border-bottom">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h1 class="h3 fw-bold text-navy mb-1">Katalog Produk Terkurasi</h1>
          <p class="text-secondary small mb-0">Hanya menampilkan produk yang telah disetujui & diverifikasi oleh KADIN.</p>
        </div>
        <div class="col-md-6 mt-3 mt-md-0 text-md-end">
          <span class="badge bg-white text-dark border px-3 py-2" id="totalCountBadge">
            Memuat produk...
          </span>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="py-5">
    <div class="container">
      <div class="row g-4">

        <!-- Filter Sidebar -->
        <div class="col-lg-3">
          <div class="card-clean p-4 sticky-top" style="top: 90px;">
            <h5 class="fw-bold mb-3 text-navy">Filter & Pencarian</h5>

            <form id="filterForm">
              <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Cari Produk / Usaha</label>
                <div class="input-group">
                  <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                  <input type="text" class="form-control border-start-0" id="searchInput" placeholder="Nama produk/usaha...">
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Kategori Produk</label>
                <select class="form-select" id="kategoriSelect">
                  <option value="">Semua Kategori</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Urutkan</label>
                <select class="form-select" id="sortSelect">
                  <option value="terbaru">Terbaru</option>
                  <option value="harga_asc">Harga: Terendah ke Tertinggi</option>
                  <option value="harga_desc">Harga: Tertinggi ke Terendah</option>
                  <option value="nama_asc">Nama: A - Z</option>
                </select>
              </div>

              <button type="submit" class="btn btn-kadin-primary w-100 mb-2">Terapkan Filter</button>
              <button type="button" id="resetBtn" class="btn btn-kadin-outline w-100 btn-sm">Reset</button>
            </form>
          </div>
        </div>

        <!-- Product Grid -->
        <div class="col-lg-9">
          <div class="row g-4" id="produkGrid">
            <div class="col-12 text-center py-5">
              <div class="spinner-border text-navy" role="status"></div>
            </div>
          </div>

          <!-- Pagination Container -->
          <div class="d-flex justify-content-center mt-5" id="paginationContainer"></div>
        </div>

      </div>
    </div>
  </main>

  <!-- Footer -->
@endsection

@push('scripts')
  @vite('resources/js/pages/katalog.js')
@endpush
