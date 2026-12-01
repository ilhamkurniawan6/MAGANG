@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'moderasi-produk', 'title' => 'Moderasi Produk'])

@section('title', 'Moderasi Produk - Administrator KADIN Hub')

@section('content')

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Moderasi & Kurasi Produk</h1>
            <p class="text-secondary small mb-0">Pastikan seluruh produk yang tayang di etalase publik memenuhi standar mutu KADIN.</p>
          </div>
          <div class="btn-group" role="group">
            <button type="button" class="btn btn-sm btn-kadin-outline active" data-filter="" onclick="filterStatus('', this)">Semua</button>
            <button type="button" class="btn btn-sm btn-kadin-outline" data-filter="menunggu_moderasi" onclick="filterStatus('menunggu_moderasi', this)">Menunggu Moderasi</button>
            <button type="button" class="btn btn-sm btn-kadin-outline" data-filter="disetujui" onclick="filterStatus('disetujui', this)">Disetujui (Tayang)</button>
            <button type="button" class="btn btn-sm btn-kadin-outline" data-filter="ditolak" onclick="filterStatus('ditolak', this)">Ditolak</button>
          </div>
        </div>

        <!-- Search & Filter Bar -->
        <div class="card-clean p-3 mb-4 bg-white">
          <div class="row g-2">
            <div class="col-md-8">
              <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari nama produk, nama UMKM...">
              </div>
            </div>
            <div class="col-md-4">
              <button class="btn btn-kadin-primary w-100" onclick="loadProdukList()">Cari Data</button>
            </div>
          </div>
        </div>

        <!-- Table Produk -->
        <div class="card-clean p-0 overflow-hidden bg-white">
          <div class="table-responsive">
            <table class="table-clean">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Produk</th>
                  <th>UMKM Pemilik</th>
                  <th>Kategori</th>
                  <th>Harga</th>
                  <th>Status</th>
                  <th>Tanggal Pengajuan</th>
                  <th class="text-end">Aksi Moderasi</th>
                </tr>
              </thead>
              <tbody id="produkTableBody">
                <tr><td colspan="8" class="text-center py-5"><div class="spinner-border text-navy"></div></td></tr>
              </tbody>
            </table>
          </div>
        </div>
@endsection

@section('modals')
  <!-- Modal Detail & Moderasi -->
  <div class="modal fade" id="moderasiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-navy"><i class="bi bi-box-seam text-warning me-2"></i> Tinjau Produk & Moderasi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="modalDetailBody">
          <div class="text-center py-4"><div class="spinner-border text-navy"></div></div>
        </div>
        <div class="modal-footer d-flex justify-content-between">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-danger btn-sm px-3" onclick="submitModerasi('ditolak')">
              <i class="bi bi-x-circle me-1"></i> Tolak Produk
            </button>
            <button type="button" class="btn btn-success btn-sm px-3" onclick="submitModerasi('disetujui')">
              <i class="bi bi-check-circle me-1"></i> Setujui & Tayangkan
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  @vite('resources/js/pages/admin/moderasi-produk.js')
@endpush
