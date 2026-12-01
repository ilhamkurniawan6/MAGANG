@extends('layouts.dashboard', ['role' => 'umkm', 'active' => 'dashboard', 'title' => 'Dashboard UMKM'])

@section('title', 'Dashboard UMKM Binaan - KADIN Digital Hub')

@section('content')

        <!-- Verification Banner Notification -->
        <div id="verificationBanner" class="mb-4"></div>

        <!-- Header Welcome -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Selamat Datang, <span id="umkmNamaUsahaText">-</span></h1>
            <p class="text-secondary small mb-0">Kelola profil usaha, skor keberlanjutan, dan katalog produk binaan Anda.</p>
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('umkm.skor-lestari') }}" class="btn btn-outline-success btn-sm px-3 d-flex align-items-center gap-1">
              <i class="bi bi-shield-check"></i> Cek Skor Lestari
            </a>
            <a href="{{ route('umkm.produk') }}" class="btn btn-kadin-gold btn-sm px-3 d-flex align-items-center gap-1">
              <i class="bi bi-plus-circle"></i> Tambah Produk
            </a>
          </div>
        </div>

        <!-- Metric Stat Cards -->
        <div class="row g-3 mb-4">
          <div class="col-sm-6 col-xl-3">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold">Skor KADIN Lestari</span>
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-tree-fill"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-1" id="statSkorLestari">0 / 100</h3>
              <div id="statLestariLevel" class="mt-1">-</div>
            </div>
          </div>

          <div class="col-sm-6 col-xl-3">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold">Produk Disetujui</span>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-check2-circle"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-1" id="statProdukDisetujui">0</h3>
              <span class="small text-muted">Aktif di etalase publik</span>
            </div>
          </div>

          <div class="col-sm-6 col-xl-3">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold">Menunggu Moderasi</span>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-clock-history"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-1" id="statProdukPending">0</h3>
              <span class="small text-muted">Sedang ditinjau admin</span>
            </div>
          </div>

          <div class="col-sm-6 col-xl-3">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold">Program Diikuti</span>
                <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-mortarboard-fill"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-1" id="statProgramDiikuti">0</h3>
              <a href="{{ route('program') }}" class="small text-primary text-decoration-none fw-semibold">Lihat program &rarr;</a>
            </div>
          </div>
        </div>

        <!-- Informasi Profil & Quick Actions -->
        <div class="row g-4 mb-4">
          <div class="col-lg-7">
            <div class="card-clean p-4 h-100">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-navy mb-0" style="font-size: 1rem;"><i class="bi bi-shop text-warning me-1"></i> Ringkasan Profil Usaha</h5>
                <a href="{{ route('umkm.profil') }}" class="btn btn-sm btn-kadin-outline py-1 px-2" style="font-size: 0.8rem;">Edit Profil</a>
              </div>
              <div class="row g-3">
                <div class="col-sm-6">
                  <small class="text-secondary d-block">Sektor Usaha</small>
                  <span class="fw-semibold text-navy" id="infoKategori">-</span>
                </div>
                <div class="col-sm-6">
                  <small class="text-secondary d-block">Status Verifikasi</small>
                  <span id="infoStatusBadge">-</span>
                </div>
                <div class="col-sm-6">
                  <small class="text-secondary d-block">Nomor WhatsApp Bisnis</small>
                  <span class="fw-semibold text-navy" id="infoKontak">-</span>
                </div>
                <div class="col-sm-6">
                  <small class="text-secondary d-block">Email Usaha</small>
                  <span class="fw-semibold text-navy" id="infoEmail">-</span>
                </div>
                <div class="col-12">
                  <small class="text-secondary d-block mb-1">Praktik Ramah Lingkungan</small>
                  <div id="infoPraktikContainer" class="d-flex flex-wrap gap-1">
                    <span class="text-muted small">Belum mengklaim praktik</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="card-clean p-4 h-100 bg-light">
              <h5 class="fw-bold text-navy mb-2" style="font-size: 1rem;"><i class="bi bi-lightning-charge-fill text-warning me-1"></i> Akselerasi Fase 2</h5>
              <p class="small text-secondary mb-3">Optimalkan partisipasi ekosistem KADIN Kota Yogyakarta:</p>
              
              <div class="d-flex flex-column gap-2">
                <a href="{{ route('umkm.skor-lestari') }}" class="p-3 bg-white rounded-3 border text-decoration-none text-dark d-flex align-items-center justify-content-between shadow-xs">
                  <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success p-2 d-flex"><i class="bi bi-patch-check-fill fs-5"></i></div>
                    <div>
                      <div class="fw-bold text-navy" style="font-size: 0.9rem;">Skor KADIN Lestari</div>
                      <small class="text-muted" style="font-size: 0.78rem;">Klaim praktik hijau & naikkan level</small>
                    </div>
                  </div>
                  <i class="bi bi-chevron-right text-muted"></i>
                </a>

                <a href="{{ route('program') }}" class="p-3 bg-white rounded-3 border text-decoration-none text-dark d-flex align-items-center justify-content-between shadow-xs">
                  <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 d-flex"><i class="bi bi-journal-bookmark-fill fs-5"></i></div>
                    <div>
                      <div class="fw-bold text-navy" style="font-size: 0.9rem;">Program & Pembinaan</div>
                      <small class="text-muted" style="font-size: 0.78rem;">Daftar pelatihan & mentoring gratis</small>
                    </div>
                  </div>
                  <i class="bi bi-chevron-right text-muted"></i>
                </a>

                <a href="{{ route('umkm.peluang-bisnis') }}" class="p-3 bg-white rounded-3 border text-decoration-none text-dark d-flex align-items-center justify-content-between shadow-xs">
                  <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-2 d-flex"><i class="bi bi-briefcase-fill fs-5"></i></div>
                    <div>
                      <div class="fw-bold text-navy" style="font-size: 0.9rem;">Peluang Bisnis (RFQ)</div>
                      <small class="text-muted" style="font-size: 0.78rem;">Tanggapi kebutuhan pengadaan B2B</small>
                    </div>
                  </div>
                  <i class="bi bi-chevron-right text-muted"></i>
                </a>
              </div>
            </div>
        <!-- Rekomendasi Program Berbasis AI (Fase 3) -->
        <div class="card-clean p-4 mb-4 border-start border-4 border-warning shadow-xs" id="aiRekomendasiSection" style="background: linear-gradient(135deg, #ffffff 0%, #fefcf3 100%);">
          <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
              <span class="badge bg-warning text-dark px-2 py-1"><i class="bi bi-stars"></i> Rekomendasi AI</span>
              <h5 class="fw-bold text-navy mb-0" style="font-size: 1rem;">Program Pembinaan yang Dipersonalisasi</h5>
            </div>
            <a href="{{ route('program') }}" class="small text-primary text-decoration-none fw-semibold">Jelajahi Semua Program &rarr;</a>
          </div>
          <p class="text-secondary small mb-3">Sistem AI KADIN menganalisis profil sektor usaha dan Skor Lestari Anda untuk merekomendasikan program peningkatan kapasitas paling tepat sasaran:</p>
          <div class="row g-3" id="aiRekomendasiCards">
            <div class="col-12 text-center py-3">
              <div class="spinner-border spinner-border-sm text-warning me-2"></div>
              <span class="small text-muted">Memuat rekomendasi AI...</span>
            </div>
          </div>
        </div>

        <!-- Tabel Produk Terakhir -->
        <div class="card-clean p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-navy mb-0" style="font-size: 1rem;"><i class="bi bi-boxes text-warning me-1"></i> Produk Terbaru Usaha Anda</h5>
            <a href="{{ route('umkm.produk') }}" class="btn btn-sm btn-kadin-outline py-1 px-2" style="font-size: 0.8rem;">Kelola Semua Produk</a>
          </div>
          <div class="table-responsive-clean">
            <table class="table-clean">
              <thead>
                <tr>
                  <th>Foto</th>
                  <th>Nama Produk</th>
                  <th>Kategori</th>
                  <th>Harga</th>
                  <th>Status Moderasi</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody id="tableProdukUmkm">
                <tr><td colspan="6" class="text-center py-4"><div class="spinner-border spinner-border-sm text-navy"></div></td></tr>
              </tbody>
            </table>
          </div>
        </div>
@endsection

@push('scripts')
  @vite('resources/js/pages/umkm/dashboard.js')
@endpush
