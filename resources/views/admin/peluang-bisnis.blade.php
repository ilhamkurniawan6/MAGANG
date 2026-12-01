@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'peluang-bisnis', 'title' => 'Pengawasan Peluang Bisnis B2B'])

@section('title', 'Pengawasan Peluang Bisnis (RFQ) - Admin KADIN')

@section('content')

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Pengawasan Peluang Bisnis B2B (RFQ)</h1>
            <p class="text-secondary small mb-0">Pantau seluruh permintaan pengadaan (RFQ) dari mitra Buyer dan respon minat dari UMKM binaan.</p>
          </div>
        </div>

        <div class="alert alert-info d-flex align-items-center gap-3 mb-4 shadow-xs" role="alert">
          <div class="rounded-circle bg-info bg-opacity-20 text-info p-2 d-flex">
            <i class="bi bi-briefcase-fill fs-4"></i>
          </div>
          <div>
            <strong>Monitoring Ekosistem B2B Procurement</strong>
            <p class="mb-0 small text-secondary">Admin dapat memantau interaksi antara Buyer dan UMKM, meninjau rincian penawaran, serta mengelola status (terbuka / ditutup) pengadaan.</p>
          </div>
        </div>

        <!-- Filter & Search Card -->
        <div class="card-clean p-3 mb-4 bg-white">
          <div class="row g-3 align-items-center">
            <div class="col-md-6">
              <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari judul pengadaan atau nama buyer...">
              </div>
            </div>
            <div class="col-md-3">
              <select class="form-select" id="filterStatus">
                <option value="">Semua Status</option>
                <option value="terbuka">Terbuka (Open)</option>
                <option value="ditutup">Ditutup (Closed)</option>
              </select>
            </div>
            <div class="col-md-3 text-end">
              <span class="text-muted small fw-semibold" id="totalPeluangText">Memuat data...</span>
            </div>
          </div>
        </div>

        <!-- Table Card -->
        <div class="card-clean p-0 overflow-hidden bg-white">
          <div class="table-responsive-clean">
            <table class="table-clean">
              <thead>
                <tr>
                  <th>Judul Pengadaan</th>
                  <th>Buyer / Pembuat</th>
                  <th>Sektor Target</th>
                  <th>Volume & Kapasitas</th>
                  <th>Peminat UMKM</th>
                  <th>Status</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody id="peluangTableBody">
                <tr>
                  <td colspan="7" class="text-center py-5 text-muted">
                    <div class="spinner-border spinner-border-sm text-navy me-2"></div> Memuat data peluang...
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
@endsection

@section('modals')
  <!-- Modal Detail Peminat UMKM -->
  <div class="modal fade" id="modalPeminat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-navy"><i class="bi bi-people-fill text-warning me-2"></i>Daftar UMKM Peminat RFQ</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3 p-3 bg-light rounded-3 border">
            <h6 class="fw-bold text-navy mb-1" id="detailJudulRfq">-</h6>
            <span class="text-secondary small" id="detailBuyerRfq">-</span>
          </div>

          <div class="table-responsive-clean">
            <table class="table-clean">
              <thead>
                <tr>
                  <th>Nama UMKM & Pemilik</th>
                  <th>Skor Lestari</th>
                  <th>Kontak WA</th>
                  <th>Catatan Penawaran</th>
                  <th>Tgl Pengajuan</th>
                </tr>
              </thead>
              <tbody id="peminatTableBody">
                <tr><td colspan="5" class="text-center py-3 text-muted">Memuat data peminat...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  @vite('resources/js/pages/admin/peluang-bisnis.js')
@endpush
