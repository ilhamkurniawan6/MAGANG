@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'verifikasi-umkm', 'title' => 'Verifikasi UMKM'])

@section('title', 'Verifikasi UMKM - Administrator KADIN Hub')

@section('content')

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Verifikasi Pendaftaran UMKM</h1>
            <p class="text-secondary small mb-0">Tinjau legalitas dan validitas data UMKM sebelum diberikan status binaan resmi.</p>
          </div>
          <!-- Filter status pills -->
          <div class="btn-group" role="group">
            <button type="button" class="btn btn-sm btn-kadin-outline active" data-filter="" onclick="filterStatus('', this)">Semua</button>
            <button type="button" class="btn btn-sm btn-kadin-outline" data-filter="pending" onclick="filterStatus('pending', this)">Pending</button>
            <button type="button" class="btn btn-sm btn-kadin-outline" data-filter="verified" onclick="filterStatus('verified', this)">Verified</button>
            <button type="button" class="btn btn-sm btn-kadin-outline" data-filter="rejected" onclick="filterStatus('rejected', this)">Rejected</button>
          </div>
        </div>

        <!-- Filter Search Bar -->
        <div class="card-clean p-3 mb-4 bg-white">
          <div class="row g-2">
            <div class="col-md-8">
              <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari nama usaha, pemilik, atau kontak WA...">
              </div>
            </div>
            <div class="col-md-4">
              <button class="btn btn-kadin-primary w-100" onclick="loadUmkmList()">Cari Data</button>
            </div>
          </div>
        </div>

        <!-- Table UMKM -->
        <div class="card-clean p-0 overflow-hidden bg-white">
          <div class="table-responsive">
            <table class="table-clean">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Usaha & Pemilik</th>
                  <th>Sektor Kategori</th>
                  <th>Kontak & Alamat</th>
                  <th>Status</th>
                  <th>Tanggal Daftar</th>
                  <th class="text-end">Aksi Verifikasi</th>
                </tr>
              </thead>
              <tbody id="umkmTableBody">
                <tr><td colspan="7" class="text-center py-5"><div class="spinner-border text-navy"></div></td></tr>
              </tbody>
            </table>
          </div>
        </div>
@endsection

@section('modals')
  <!-- Modal Detail & Verifikasi -->
  <div class="modal fade" id="verifikasiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-navy"><i class="bi bi-patch-check-fill text-warning me-2"></i> Tinjau Profil UMKM</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="modalDetailBody">
          <div class="text-center py-4"><div class="spinner-border text-navy"></div></div>
        </div>
        <div class="modal-footer d-flex justify-content-between">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-danger btn-sm px-3" onclick="submitVerifikasi('rejected')">
              <i class="bi bi-x-circle me-1"></i> Tolak (Reject)
            </button>
            <button type="button" class="btn btn-success btn-sm px-3" onclick="submitVerifikasi('verified')">
              <i class="bi bi-check-circle me-1"></i> Verifikasi (Approve)
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  @vite('resources/js/pages/admin/verifikasi-umkm.js')
@endpush
