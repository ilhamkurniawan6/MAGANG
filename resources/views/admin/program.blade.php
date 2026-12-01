@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'program', 'title' => 'Kelola Program Pembinaan'])

@section('title', 'Kelola Program & Pembinaan - Admin KADIN')

@section('content')

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Kelola Program Pembinaan & Inkubasi</h1>
            <p class="text-secondary small mb-0">Buat pelatihan, lokakarya, kurasi pendaftar UMKM, dan rekap presensi kehadiran.</p>
          </div>
          <div>
            <button class="btn btn-kadin-gold btn-sm d-flex align-items-center gap-1" id="btnTambahProgram">
              <i class="bi bi-plus-circle"></i> Buat Program Baru
            </button>
          </div>
        </div>

        <!-- Table Card -->
        <div class="card-clean p-0 overflow-hidden bg-white mb-4">
          <div class="table-responsive-clean">
            <table class="table-clean">
              <thead>
                <tr>
                  <th>Nama Program</th>
                  <th>Jenis</th>
                  <th>Jadwal Pelaksanaan</th>
                  <th>Peserta UMKM</th>
                  <th>Status</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody id="programTableBody">
                <tr>
                  <td colspan="6" class="text-center py-5 text-muted">
                    <div class="spinner-border spinner-border-sm text-navy me-2"></div> Memuat data program...
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
@endsection

@section('modals')
  <!-- Modal Form Program (Create / Edit) -->
  <div class="modal fade" id="modalProgram" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-navy" id="modalProgramTitle"><i class="bi bi-calendar-plus text-warning me-2"></i>Buat Program Pembinaan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formProgram">
          <div class="modal-body p-4">
            <input type="hidden" id="programId">

            <div class="mb-3">
              <label class="form-label">Judul Program <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="programJudul" placeholder="Contoh: Lokakarya Standarisasi Kemasan Ramah Lingkungan & Ekspor" required>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label">Jenis Program <span class="text-danger">*</span></label>
                <select class="form-select" id="programJenis" required>
                  <option value="pelatihan">Pelatihan</option>
                  <option value="seminar">Seminar / Workshop</option>
                  <option value="pendampingan">Pendampingan & Inkubasi</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Status Publikasi <span class="text-danger">*</span></label>
                <select class="form-select" id="programStatus" required>
                  <option value="draft">Draft (Belum Tampil)</option>
                  <option value="published">Published (Pendaftaran Buka)</option>
                  <option value="selesai">Selesai</option>
                </select>
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="programTglMulai" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="programTglSelesai" required>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Deskripsi & Materi Program <span class="text-danger">*</span></label>
              <textarea class="form-control" id="programDeskripsi" rows="4" placeholder="Jelaskan materi, fasilitator, manfaat, dan syarat peserta..." required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-kadin-primary btn-sm" id="btnSubmitProgram">
              <i class="bi bi-save me-1"></i> Simpan Program
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Presensi & Daftar Peserta -->
  <div class="modal fade" id="modalPeserta" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-navy"><i class="bi bi-people-fill text-warning me-2"></i>Daftar Peserta & Presensi Kehadiran</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3 p-3 bg-light rounded-3 border">
            <h6 class="fw-bold text-navy mb-1" id="pesertaProgramNama">-</h6>
            <span class="text-secondary small" id="pesertaProgramSub">-</span>
          </div>

          <div class="table-responsive-clean">
            <table class="table-clean">
              <thead>
                <tr>
                  <th>Nama UMKM</th>
                  <th>Pemilik</th>
                  <th>Kontak WA</th>
                  <th>Tgl Daftar</th>
                  <th class="text-center">Status Kehadiran</th>
                </tr>
              </thead>
              <tbody id="pesertaTableBody">
                <tr><td colspan="5" class="text-center py-4 text-muted">Memuat peserta...</td></tr>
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
  @vite('resources/js/pages/admin/program.js')
@endpush
