@extends('layouts.dashboard', ['role' => 'buyer', 'active' => 'peluang-bisnis', 'title' => 'Kelola Pengadaan (RFQ)'])

@section('title', 'Kelola Pengadaan (RFQ) - Buyer Hub KADIN')

@section('content')

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Kelola Permintaan Pengadaan (RFQ)</h1>
            <p class="text-secondary small mb-0">Publikasikan kebutuhan pengadaan B2B Anda dan hubungi langsung UMKM yang menyatakan kesanggupan memasok.</p>
          </div>
          <div>
            <button class="btn btn-kadin-gold btn-sm d-flex align-items-center gap-1" id="btnTambahRfq">
              <i class="bi bi-plus-circle"></i> Publikasikan RFQ Baru
            </button>
          </div>
        </div>

        <div class="alert alert-info d-flex align-items-center gap-3 mb-4 shadow-xs" role="alert">
          <i class="bi bi-chat-dots-fill text-info fs-3"></i>
          <div>
            <strong>Business Matching B2B Terkurasi</strong>
            <p class="mb-0 small text-secondary">Tinjau kesanggupan dan skor keberlanjutan UMKM mitra. Hubungi langsung melalui WhatsApp resmi untuk negosiasi cepat.</p>
          </div>
        </div>

        <!-- Table RFQ -->
        <div class="card-clean p-0 overflow-hidden bg-white mb-4">
          <div class="table-responsive-clean">
            <table class="table-clean">
              <thead>
                <tr>
                  <th>Judul Pengadaan (RFQ)</th>
                  <th>Target Sektor</th>
                  <th>Target Volume</th>
                  <th>Kapasitas / Waktu</th>
                  <th>Respon UMKM</th>
                  <th>Status</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody id="rfqTableBody">
                <tr>
                  <td colspan="7" class="text-center py-5 text-muted">
                    <div class="spinner-border spinner-border-sm text-navy me-2"></div> Memuat data RFQ...
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
@endsection

@section('modals')
  <!-- Modal Tambah RFQ -->
  <div class="modal fade" id="modalRfq" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-navy"><i class="bi bi-send-plus text-warning me-2"></i>Publikasikan Permintaan Pengadaan (RFQ)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formRfq">
          <div class="modal-body p-4">
            <div class="mb-3">
              <label class="form-label">Judul Kebutuhan Pengadaan <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="rfqJudul" placeholder="Contoh: Pengadaan 500 Box Hampers Batik & Kopi Lokal untuk Seminar Nasional" required>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label">Kategori Sektor Target <span class="text-danger">*</span></label>
                <select class="form-select" id="rfqKategori" required>
                  <option value="">Pilih Kategori...</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Target Volume / Kuantitas</label>
                <input type="text" class="form-control" id="rfqTargetVolume" placeholder="Contoh: 500 Pcs / 100 Kg / 20 Paket">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Kapasitas / Waktu Pengadaan</label>
              <input type="text" class="form-control" id="rfqKapasitas" placeholder="Contoh: 50-100 pcs/minggu atau Siap kirim Mei 2026">
            </div>

            <div class="mb-3">
              <label class="form-label">Spesifikasi Detail & Ketentuan <span class="text-danger">*</span></label>
              <textarea class="form-control" id="rfqDeskripsi" rows="4" placeholder="Jelaskan spesifikasi mutu, syarat kemasan ramah lingkungan (jika ada), dan kriteria yang dicari..." required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-kadin-primary btn-sm" id="btnSubmitRfq">
              <i class="bi bi-broadcast me-1"></i> Publikasikan RFQ
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Peminat UMKM -->
  <div class="modal fade" id="modalPeminat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-navy"><i class="bi bi-people-fill text-warning me-2"></i>Daftar UMKM Peminat & Kontak Bisnis</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-4 bg-light p-3 rounded-3 border">
            <h6 class="fw-bold text-navy mb-1" id="viewRfqJudul">-</h6>
            <div class="text-secondary small" id="viewRfqSub">-</div>
          </div>

          <div class="table-responsive-clean">
            <table class="table-clean">
              <thead>
                <tr>
                  <th>Profil UMKM</th>
                  <th>Skor KADIN Lestari</th>
                  <th>Praktik Ramah Lingkungan</th>
                  <th>Catatan Penawaran</th>
                  <th>Tgl Respon</th>
                  <th class="text-end">Kontak Langsung</th>
                </tr>
              </thead>
              <tbody id="peminatBuyerTableBody">
                <tr><td colspan="6" class="text-center py-4 text-muted">Memuat data respon UMKM...</td></tr>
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

  <!-- Modal AI Matchmaking UMKM (Fase 3) -->
  <div class="modal fade" id="modalAiMatching" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header" style="background: linear-gradient(135deg, #0b1e38 0%, #173866 100%); color: #fff;">
          <h5 class="modal-title fw-bold text-white"><i class="bi bi-stars text-warning me-2"></i>AI Business Matchmaking KADIN Hub</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <div class="alert alert-light border d-flex align-items-center gap-3 mb-4">
            <div class="rounded-circle bg-warning bg-opacity-20 text-warning p-2 d-flex"><i class="bi bi-robot fs-4"></i></div>
            <div>
              <div class="fw-bold text-navy" id="aiMatchingRfqJudul">-</div>
              <small class="text-secondary">Sistem AI menyaring UMKM terverifikasi yang memiliki kapasitas produksi dan kategori relevan terhadap RFQ Anda.</small>
            </div>
          </div>

          <div id="aiMatchingContent">
            <div class="text-center py-5">
              <div class="spinner-border text-warning mb-2"></div>
              <p class="text-secondary small">Sedang menganalisis kandidat mitra UMKM terbaik...</p>
            </div>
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
  @vite('resources/js/pages/buyer/peluang-bisnis.js')
@endpush
