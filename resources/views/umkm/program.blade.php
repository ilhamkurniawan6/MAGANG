@extends('layouts.dashboard', ['role' => 'umkm', 'active' => 'program', 'title' => 'Program & Pembinaan'])

@section('title', 'Program & Pembinaan - UMKM Hub KADIN')

@section('content')

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Program & Pembinaan KADIN</h1>
            <p class="text-secondary small mb-0">Tingkatkan kapasitas usaha dan Skor KADIN Lestari Anda melalui pelatihan & pendampingan kurator.</p>
          </div>
        </div>

        <!-- Section AI Rekomendasi Program (Fase 3) -->
        <div class="card-clean p-4 mb-4 border-start border-4 border-warning shadow-xs" style="background: linear-gradient(135deg, #ffffff 0%, #fefcf3 100%);">
          <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
              <span class="badge bg-warning text-dark px-2 py-1"><i class="bi bi-stars"></i> Rekomendasi AI</span>
              <h5 class="fw-bold text-navy mb-0" style="font-size: 1rem;">Program yang Paling Relevan Untuk Anda</h5>
            </div>
            <span class="small text-muted" id="aiSkorInfo">Analisis Skor Lestari & Profil Sektor</span>
          </div>
          <div class="row g-3" id="aiRekomendasiProgramCards">
            <div class="col-12 text-center py-3">
              <div class="spinner-border spinner-border-sm text-warning me-2"></div>
              <span class="small text-muted">Menganalisis rekomendasi terbaik...</span>
            </div>
          </div>
        </div>

        <ul class="nav nav-pills mb-4" id="programTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold" id="tab-tersedia" data-bs-toggle="pill" data-bs-target="#pills-tersedia" type="button" role="tab">
              <i class="bi bi-grid me-1"></i> Semua Program Tersedia
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="tab-terdaftar" data-bs-toggle="pill" data-bs-target="#pills-terdaftar" type="button" role="tab">
              <i class="bi bi-check2-circle me-1"></i> Riwayat Partisipasi Saya
            </button>
          </li>
        </ul>

        <div class="tab-content" id="programTabContent">
          <!-- Program Tersedia -->
          <div class="tab-pane fade show active" id="pills-tersedia" role="tabpanel">
            <div id="programListContainer" class="row g-4">
              <div class="col-12 text-center py-5 text-muted">
                <div class="spinner-border spinner-border-sm text-navy me-2"></div> Memuat program...
              </div>
            </div>
          </div>

          <!-- Riwayat Partisipasi -->
          <div class="tab-pane fade" id="pills-terdaftar" role="tabpanel">
            <div class="card-clean p-0 overflow-hidden bg-white">
              <div class="table-responsive-clean">
                <table class="table-clean">
                  <thead>
                    <tr>
                      <th>Nama Program</th>
                      <th>Jenis</th>
                      <th>Jadwal Pelaksanaan</th>
                      <th>Status Partisipasi</th>
                    </tr>
                  </thead>
                  <tbody id="riwayatTableBody">
                    <tr>
                      <td colspan="4" class="text-center py-4 text-muted">
                        <div class="spinner-border spinner-border-sm text-navy me-2"></div> Memuat riwayat...
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
@endsection

@push('scripts')
  @vite('resources/js/pages/umkm/program.js')
@endpush
