@extends('layouts.dashboard', ['role' => 'umkm', 'active' => 'peluang-bisnis', 'title' => 'Peluang Bisnis B2B (RFQ)'])

@section('title', 'Peluang Bisnis B2B (RFQ) - UMKM Hub KADIN')

@section('content')

        <!-- Header Title -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Peluang Bisnis & Pengadaan B2B (RFQ)</h1>
            <p class="text-secondary small mb-0">Permintaan pengadaan resmi dari mitra korporat & buyer terverifikasi KADIN. Nyatakan kesanggupan usaha Anda!</p>
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('umkm.produk') }}" class="btn btn-kadin-outline btn-sm d-flex align-items-center gap-1">
              <i class="bi bi-boxes"></i> Kelola Produk
            </a>
            <a href="{{ route('umkm.skor-lestari') }}" class="btn btn-outline-success btn-sm d-flex align-items-center gap-1">
              <i class="bi bi-shield-check"></i> Skor Lestari
            </a>
          </div>
        </div>

        <!-- Banner Info -->
        <div class="alert alert-info d-flex align-items-center gap-3 mb-4 shadow-xs" role="alert">
          <div class="rounded-circle bg-info bg-opacity-20 text-info p-2 d-flex">
            <i class="bi bi-briefcase-fill fs-4"></i>
          </div>
          <div>
            <strong>Akses Langsung ke Pengadaan Korporat</strong>
            <p class="mb-0 small text-secondary">Setiap respon minat Anda diteruskan langsung kepada pihak pengadaan/buyer. Pastikan profil dan produk usaha Anda sudah terverifikasi.</p>
          </div>
        </div>

        <!-- Stat Cards -->
        <div class="row g-3 mb-4">
          <div class="col-sm-6 col-xl-4">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold">Peluang Pengadaan Terbuka</span>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-megaphone-fill"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-1" id="statTotalPeluang">0</h3>
              <span class="small text-muted">Kebutuhan pengadaan aktif</span>
            </div>
          </div>

          <div class="col-sm-6 col-xl-4">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold">Minat Saya Terkirim</span>
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-check2-circle"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-1" id="statMinatSaya">0</h3>
              <span class="small text-muted">Pengadaan yang Anda tanggapi</span>
            </div>
          </div>

          <div class="col-sm-6 col-xl-4">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold">Sektor Pengadaan Aktif</span>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-tags-fill"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-1" id="statSektorAktif">0</h3>
              <span class="small text-muted">Kategori industri terlibat</span>
            </div>
          </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="card-clean p-3 mb-4 bg-white">
          <div class="row g-3 align-items-center">
            <div class="col-lg-5 col-md-6">
              <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari judul pengadaan atau nama buyer...">
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <select class="form-select" id="filterKategori">
                <option value="">Semua Sektor Kategori</option>
              </select>
            </div>
            <div class="col-lg-2 col-md-6">
              <select class="form-select" id="filterMinatStatus">
                <option value="all">Semua Peluang</option>
                <option value="belum">Belum Ditanggapi</option>
                <option value="sudah">Minat Terkirim</option>
              </select>
            </div>
            <div class="col-lg-2 col-md-6 text-end">
              <button class="btn btn-kadin-outline btn-sm w-100" id="btnResetFilter">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
              </button>
            </div>
          </div>
        </div>

        <!-- Peluang List Grid -->
        <div id="peluangListContainer" class="row g-4">
          <div class="col-12 text-center py-5 text-muted">
            <div class="spinner-border spinner-border-sm text-navy me-2"></div> Memuat peluang bisnis...
          </div>
        </div>
@endsection

@section('modals')
  <!-- Modal Ajukan Minat -->
  <div class="modal fade" id="modalMinat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-navy"><i class="bi bi-send-check text-warning me-2"></i>Nyatakan Minat Pengadaan (RFQ)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formMinat">
          <div class="modal-body p-4">
            <input type="hidden" id="minatPeluangId">
            <div class="mb-3 p-3 bg-light rounded-3 border">
              <label class="form-label text-secondary small fw-bold text-uppercase mb-1">Kebutuhan Pengadaan</label>
              <div class="fw-bold text-navy" id="minatJudulPeluang">-</div>
              <div class="small text-muted mt-1"><i class="bi bi-building me-1"></i>Buyer: <span id="minatBuyerNama" class="fw-semibold text-dark">-</span></div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold text-navy">Pesan Penawaran / Catatan Kesanggupan <span class="text-danger">*</span></label>
              <textarea class="form-control" id="minatCatatan" rows="4" placeholder="Jelaskan kesanggupan spesifikasi barang/jasa, kapasitas produksi, estimasi waktu penyelesaian, dan portofolio pendukung..." required></textarea>
              <small class="form-text text-muted">Pesan ini beserta profil dan kontak WhatsApp usaha Anda akan langsung diteruskan kepada pihak Buyer.</small>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-kadin-gold btn-sm" id="btnSubmitMinat">
              <i class="bi bi-send me-1"></i> Kirim Pernyataan Minat
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  @vite('resources/js/pages/umkm/peluang-bisnis.js')
@endpush
