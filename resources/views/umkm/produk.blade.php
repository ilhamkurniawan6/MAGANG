@extends('layouts.dashboard', ['role' => 'umkm', 'active' => 'produk', 'title' => 'Kelola Produk'])

@section('title', 'Kelola Produk - UMKM KADIN Hub')

@section('content')

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Katalog Produk Usaha</h1>
            <p class="text-secondary small mb-0">Kelola daftar produk Anda. Setiap penambahan atau pembaruan akan melewati proses kurasi admin.</p>
          </div>
          <button type="button" class="btn btn-kadin-gold btn-sm px-3 d-flex align-items-center gap-1" onclick="bukaModalProduk()">
            <i class="bi bi-plus-circle"></i> Tambah Produk Baru
          </button>
        </div>

        <!-- Table Produk -->
        <div class="card-clean p-0 overflow-hidden bg-white">
          <div class="table-responsive">
            <table class="table-clean">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Foto & Nama Produk</th>
                  <th>Kategori</th>
                  <th>Harga (Rp)</th>
                  <th>Status Moderasi</th>
                  <th>Terakhir Update</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody id="produkTableBody">
                <tr><td colspan="7" class="text-center py-5"><div class="spinner-border text-navy"></div></td></tr>
              </tbody>
            </table>
          </div>
        </div>
@endsection

@section('modals')
  <!-- Modal Form Tambah/Edit Produk -->
  <div class="modal fade" id="produkModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form id="produkForm">
          <div class="modal-header">
            <h5 class="modal-title fw-bold text-navy" id="modalTitle">Tambah Produk Baru</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="editProdukId">
            
            <div class="alert alert-info py-2 px-3 small mb-3">
              <i class="bi bi-info-circle-fill me-1"></i> Produk yang disimpan akan berstatus <strong>Menunggu Moderasi</strong> sampai disetujui oleh admin.
            </div>

            <div class="row g-3">
              <div class="col-md-8">
                <label class="form-label small fw-semibold text-secondary">Nama Produk <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="namaProduk" required placeholder="Contoh: Kemeja Batik Tulis Sutra">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold text-secondary">Kategori Produk <span class="text-danger">*</span></label>
                <select class="form-select" id="kategoriProdukId" required></select>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold text-secondary">Harga Produk (Rp) <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="hargaProduk" required min="0" step="1000" placeholder="Contoh: 150000">
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold text-secondary">Foto Produk</label>
                <input type="file" class="form-control" id="fotoProduk" accept="image/jpeg,image/png,image/webp">
                <small class="text-muted" style="font-size: 0.72rem;">Format JPG/PNG/WebP maks. 2MB</small>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold text-secondary">Deskripsi Rinci Produk <span class="text-danger">*</span></label>
                <textarea class="form-control" id="deskripsiProduk" rows="4" required placeholder="Jelaskan bahan, ukuran, spesifikasi, dan keunggulan produk..."></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" id="saveProdukBtn" class="btn btn-kadin-primary btn-sm px-4">
              Simpan Produk
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  @vite('resources/js/pages/umkm/produk.js')
@endpush
