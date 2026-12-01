@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'skor-lestari', 'title' => 'Skor KADIN Lestari'])

@section('title', 'Skor KADIN Lestari & Pendampingan - Admin KADIN')

@section('content')

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Skor KADIN Lestari & Prioritas Pendampingan</h1>
            <p class="text-secondary small mb-0">Pantau implementasi praktik hijau UMKM, berikan catatan pendampingan, dan verifikasi klaim ramah lingkungan.</p>
          </div>
        </div>

        <!-- Info Banner (Non-judgmental Framing) -->
        <div class="alert alert-info d-flex align-items-start gap-3 mb-4 shadow-xs" role="alert">
          <div class="rounded-circle bg-info bg-opacity-20 text-info p-2 d-flex">
            <i class="bi bi-tree-fill fs-4"></i>
          </div>
          <div>
            <strong>Daftar Prioritas Pendampingan KADIN</strong>
            <p class="mb-0 small text-secondary">
              Tabel ini mengurutkan UMKM binaan. Skor yang lebih rendah menjadi indikasi prioritas bagi tim kurator KADIN untuk mengagendakan kunjungan pendampingan aktif, bimbingan efisiensi energi, pengelolaan limbah, atau kemasan ramah lingkungan.
            </p>
          </div>
        </div>

        <!-- Filter & Search Card -->
        <div class="card-clean p-3 mb-4 bg-white">
          <div class="row g-3 align-items-center">
            <div class="col-md-5">
              <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari nama usaha atau pemilik...">
              </div>
            </div>
            <div class="col-md-4">
              <select class="form-select" id="filterLevel">
                <option value="">Semua Level Skor</option>
                <option value="bronze">Bronze (0 - 49) — Butuh Pendampingan</option>
                <option value="silver">Silver (50 - 79) — Berkembang</option>
                <option value="gold">Gold (80 - 100) — Unggul & Berkelanjutan</option>
              </select>
            </div>
            <div class="col-md-3 text-end">
              <span class="text-muted small fw-semibold" id="totalUmkmText">Memuat total...</span>
            </div>
          </div>
        </div>

        <!-- Table Card -->
        <div class="card-clean p-0 overflow-hidden bg-white">
          <div class="table-responsive-clean">
            <table class="table-clean">
              <thead>
                <tr>
                  <th>UMKM & Pemilik</th>
                  <th>Skor Lestari</th>
                  <th>Level</th>
                  <th>Praktik Ramah Lingkungan</th>
                  <th>Catatan Pembinaan</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody id="umkmTableBody">
                <tr>
                  <td colspan="6" class="text-center py-5 text-muted">
                    <div class="spinner-border spinner-border-sm text-navy me-2"></div> Memuat data Skor Lestari...
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
@endsection

@section('modals')
  <!-- Modal Tambah Catatan Pembinaan -->
  <div class="modal fade" id="modalCatatan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-navy"><i class="bi bi-journal-plus text-warning me-2"></i>Tambah Catatan Pembinaan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formCatatan">
          <div class="modal-body p-4">
            <input type="hidden" id="catatanUmkmId">
            <div class="mb-3 p-3 bg-light rounded-3 border">
              <label class="form-label text-secondary small fw-bold text-uppercase mb-1">UMKM Sasaran</label>
              <div class="fw-bold text-navy fs-6" id="catatanNamaUmkm">-</div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-6">
                <label class="form-label">Jenis Interaksi <span class="text-danger">*</span></label>
                <select class="form-select" id="catatanJenis" required>
                  <option value="kunjungan">Kunjungan Lapangan</option>
                  <option value="follow_up">Follow Up / Konsultasi</option>
                  <option value="pelatihan">Pelatihan Khusus</option>
                </select>
              </div>
              <div class="col-6">
                <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="catatanTanggal" required>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Hasil Pembinaan & Rekomendasi <span class="text-danger">*</span></label>
              <textarea class="form-control" id="catatanTeks" rows="4" placeholder="Tuliskan evaluasi usaha, kendala UMKM, solusi yang diberikan, serta target perbaikan..." required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-kadin-primary btn-sm" id="btnSubmitCatatan">
              <i class="bi bi-save me-1"></i> Simpan Catatan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Verifikasi Praktik Hijau -->
  <div class="modal fade" id="modalVerifikasiPraktik" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-navy"><i class="bi bi-patch-check-fill text-success me-2"></i>Verifikasi Praktik Ramah Lingkungan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formVerifikasiPraktik">
          <div class="modal-body p-4">
            <input type="hidden" id="verifUmkmId">
            <div class="mb-3 p-3 bg-light rounded-3 border">
              <label class="form-label text-secondary small fw-bold text-uppercase mb-1">UMKM Sasaran</label>
              <div class="fw-bold text-navy fs-6" id="verifNamaUmkm">-</div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold text-navy">Status Verifikasi Lapangan</label>
              <div class="form-check form-switch fs-6 mt-1">
                <input class="form-check-input" type="checkbox" id="verifCheckStatus">
                <label class="form-check-label fw-semibold" for="verifCheckStatus" id="verifStatusLabel">Belum Diverifikasi</label>
              </div>
              <small class="form-text text-muted">Centang jika kurator KADIN telah meninjau bukti implementasi ramah lingkungan secara langsung / administratif.</small>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success btn-sm" id="btnSubmitVerif">
              <i class="bi bi-check-lg me-1"></i> Simpan Verifikasi
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  @vite('resources/js/pages/admin/skor-lestari.js')
@endpush
