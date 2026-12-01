@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'dashboard', 'title' => 'Dashboard Administrator'])

@section('title', 'Dashboard Administrator - KADIN Digital Hub')

@section('content')

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Ikhtisar Ekosistem KADIN</h1>
            <p class="text-secondary small mb-0">Pantau verifikasi UMKM, kurasi produk, Skor Lestari, dan program pembinaan.</p>
          </div>
          <div class="badge bg-white text-secondary border px-3 py-2 fw-medium shadow-xs" id="currentDate">-</div>
        </div>

        <!-- Metric Stat Cards -->
        <div class="row g-3 mb-4">
          <div class="col-sm-6 col-xl-3">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-secondary small fw-semibold">Menunggu Verifikasi</span>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-hourglass-split"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-2" id="statUmkmPending">-</h3>
              <a href="{{ route('admin.verifikasi-umkm') }}?status=pending" class="small text-navy text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
                Tinjau UMKM <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>

          <div class="col-sm-6 col-xl-3">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-secondary small fw-semibold">Menunggu Moderasi</span>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-box-seam"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-2" id="statProdukPending">-</h3>
              <a href="{{ route('admin.moderasi-produk') }}?status=menunggu_moderasi" class="small text-navy text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
                Moderasi Produk <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>

          <div class="col-sm-6 col-xl-3">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-secondary small fw-semibold">UMKM Terverifikasi</span>
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-patch-check"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-2" id="statUmkmVerified">-</h3>
              <a href="{{ route('admin.skor-lestari') }}" class="small text-success text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
                Cek Skor Lestari <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>

          <div class="col-sm-6 col-xl-3">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-secondary small fw-semibold">Program Pembinaan</span>
                <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-mortarboard"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-2" id="statProgramAktif">-</h3>
              <a href="{{ route('program') }}" class="small text-info text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
                Kelola Program <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- Quick Access Tables -->
        <div class="row g-4">
          <!-- Antrean UMKM Baru -->
          <div class="col-lg-6">
            <div class="card-clean h-100 p-4">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-navy mb-0" style="font-size: 1rem;">
                  <i class="bi bi-building-exclamation text-warning me-1"></i> Pendaftaran UMKM Terbaru
                </h5>
                <a href="{{ route('admin.verifikasi-umkm') }}" class="btn btn-sm btn-kadin-outline py-1 px-2" style="font-size: 0.8rem;">Lihat Semua</a>
              </div>
              <div class="table-responsive-clean">
                <table class="table-clean">
                  <thead>
                    <tr>
                      <th>Usaha</th>
                      <th>Kategori</th>
                      <th>Status</th>
                      <th class="text-end">Aksi</th>
                    </tr>
                  </thead>
                  <tbody id="tableUmkmRecent">
                    <tr><td colspan="4" class="text-center py-4"><div class="spinner-border spinner-border-sm text-navy"></div></td></tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Antrean Produk Baru -->
          <div class="col-lg-6">
            <div class="card-clean h-100 p-4">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-navy mb-0" style="font-size: 1rem;">
                  <i class="bi bi-box-arrow-in-up text-warning me-1"></i> Pengajuan Produk Baru
                </h5>
                <a href="{{ route('admin.moderasi-produk') }}" class="btn btn-sm btn-kadin-outline py-1 px-2" style="font-size: 0.8rem;">Lihat Semua</a>
              </div>
              <div class="table-responsive-clean">
                <table class="table-clean">
                  <thead>
                    <tr>
                      <th>Produk</th>
                      <th>UMKM</th>
                      <th>Harga</th>
                      <th class="text-end">Status</th>
                    </tr>
                  </thead>
                  <tbody id="tableProdukRecent">
                    <tr><td colspan="4" class="text-center py-4"><div class="spinner-border spinner-border-sm text-navy"></div></td></tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
@endsection

@push('scripts')
  @vite('resources/js/pages/admin/dashboard.js')
@endpush
