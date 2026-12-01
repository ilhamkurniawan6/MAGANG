<<<<<<< HEAD
@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'skor-lestari', 'title' => 'Skor KADIN Lestari'])

@section('title', 'Skor KADIN Lestari & Pendampingan - Admin KADIN')

@section('content')
=======
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Skor KADIN Lestari & Pendampingan - Admin KADIN</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  @vite(['resources/css/kadin.css', 'resources/js/app.js'])
</head>
<body>

  <div class="dashboard-wrapper">
    <!-- Sidebar Container -->
    <div id="sidebar-container"></div>

    <div class="dashboard-main">
      <!-- Topbar Container -->
      <div id="topbar-container"></div>

      <!-- Main Content -->
      <main class="dashboard-content">
        <div id="alert-container"></div>
>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f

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
<<<<<<< HEAD
@endsection

@section('modals')
=======

      </main>
    </div>
  </div>

>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f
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
<<<<<<< HEAD
@endsection

@push('scripts')
  @vite('resources/js/pages/admin/skor-lestari.js')
@endpush
=======

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', async () => {
      if (!auth.guard(['admin'])) return;

      document.getElementById('sidebar-container').innerHTML = ui.renderDashboardSidebar('skor-lestari');
      document.getElementById('topbar-container').innerHTML = ui.renderDashboardTopbar('Skor KADIN Lestari');

      let allUmkm = [];
      const modalCatatan = new bootstrap.Modal(document.getElementById('modalCatatan'));
      const modalVerif = new bootstrap.Modal(document.getElementById('modalVerifikasiPraktik'));

      document.getElementById('catatanTanggal').value = new Date().toISOString().split('T')[0];

      async function loadData() {
        try {
          const res = await api.get('/admin/skor-lestari');
          allUmkm = res.data || [];
          document.getElementById('totalUmkmText').innerText = `Total: ${allUmkm.length} UMKM Binaan`;
          renderTable();
        } catch (err) {
          ui.showAlert(err.message || 'Gagal memuat data Skor Lestari', 'danger');
        }
      }

      function renderTable() {
        const query = document.getElementById('searchInput').value.toLowerCase().trim();
        const levelFilter = document.getElementById('filterLevel').value;

        const filtered = allUmkm.filter(u => {
          const ownerName = (u.user?.nama || u.user?.name || '').toLowerCase();
          const matchQuery = !query || u.nama_usaha.toLowerCase().includes(query) || ownerName.includes(query);
          const matchLevel = !levelFilter || (u.skor_lestari_level || 'bronze').toLowerCase() === levelFilter;
          return matchQuery && matchLevel;
        });

        const tbody = document.getElementById('umkmTableBody');
        if (!filtered.length) {
          tbody.innerHTML = `
            <tr>
              <td colspan="6" class="text-center py-5 text-muted">Tidak ada data UMKM yang cocok dengan filter.</td>
            </tr>
          `;
          return;
        }

        tbody.innerHTML = filtered.map(u => {
          const praktiks = Array.isArray(u.praktik_ramah_lingkungan) ? u.praktik_ramah_lingkungan : [];
          const isVerif = !!u.praktik_terverifikasi;
          const levelBadge = ui.renderLestariBadge(u.skor_lestari_level || 'bronze', u.skor_lestari || 0);
          const ownerName = u.user?.nama || u.user?.name || '-';

          return `
            <tr>
              <td>
                <div class="fw-bold text-navy">${u.nama_usaha}</div>
                <small class="text-secondary"><i class="bi bi-person me-1"></i>${ownerName} &bull; ${u.kategori?.nama_kategori || 'Umum'}</small>
              </td>
              <td>
                <span class="fs-5 fw-bold text-navy">${u.skor_lestari ?? 0}</span><span class="text-muted small">/100</span>
              </td>
              <td>${levelBadge}</td>
              <td>
                <div class="d-flex align-items-center gap-1">
                  <span class="badge ${isVerif ? 'bg-success' : 'bg-secondary'}">
                    <i class="bi ${isVerif ? 'bi-patch-check-fill' : 'bi-dash-circle'} me-1"></i>
                    ${isVerif ? 'Terverifikasi' : 'Klaim Mandiri'} (${praktiks.length})
                  </span>
                  <button class="btn btn-outline-secondary btn-sm p-1 btn-verif-praktik" data-id="${u.id}" data-name="${u.nama_usaha.replace(/"/g, '&quot;')}" data-verif="${isVerif}" title="Ubah verifikasi hijau">
                    <i class="bi bi-pencil-square small"></i>
                  </button>
                </div>
              </td>
              <td>
                <span class="badge bg-light text-dark border"><i class="bi bi-journal-text me-1"></i>${u.catatan_pembinaan_count || 0} Catatan</span>
              </td>
              <td class="text-end">
                <button class="btn btn-sm btn-kadin-outline py-1 px-2 btn-add-catatan" data-id="${u.id}" data-name="${u.nama_usaha.replace(/"/g, '&quot;')}">
                  <i class="bi bi-plus-circle me-1"></i> Catatan
                </button>
              </td>
            </tr>
          `;
        }).join('');

        // Bind Tambah Catatan
        document.querySelectorAll('.btn-add-catatan').forEach(btn => {
          btn.addEventListener('click', () => {
            document.getElementById('catatanUmkmId').value = btn.getAttribute('data-id');
            document.getElementById('catatanNamaUmkm').innerText = btn.getAttribute('data-name');
            document.getElementById('catatanTeks').value = '';
            modalCatatan.show();
          });
        });

        // Bind Verifikasi Praktik
        document.querySelectorAll('.btn-verif-praktik').forEach(btn => {
          btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name');
            const isVerif = btn.getAttribute('data-verif') === 'true';

            document.getElementById('verifUmkmId').value = id;
            document.getElementById('verifNamaUmkm').innerText = name;
            document.getElementById('verifCheckStatus').checked = isVerif;
            document.getElementById('verifStatusLabel').innerText = isVerif ? 'Sudah Terverifikasi' : 'Belum Diverifikasi';
            modalVerif.show();
          });
        });
      }

      // Filter listeners
      document.getElementById('searchInput').addEventListener('input', renderTable);
      document.getElementById('filterLevel').addEventListener('change', renderTable);

      // Verifikasi toggle label update
      document.getElementById('verifCheckStatus').addEventListener('change', (e) => {
        document.getElementById('verifStatusLabel').innerText = e.target.checked ? 'Sudah Terverifikasi' : 'Belum Diverifikasi';
      });

      // Submit Catatan Pembinaan
      document.getElementById('formCatatan').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('catatanUmkmId').value;
        const jenis = document.getElementById('catatanJenis').value;
        const tanggal = document.getElementById('catatanTanggal').value;
        const catatan = document.getElementById('catatanTeks').value.trim();
        const submitBtn = document.getElementById('btnSubmitCatatan');

        submitBtn.disabled = true;
        try {
          await api.post(`/admin/umkm/${id}/catatan-pembinaan`, { jenis, tanggal, catatan });
          modalCatatan.hide();
          ui.showAlert('Catatan pembinaan berhasil disimpan & Skor Lestari diperbarui!', 'success');
          await loadData();
        } catch (err) {
          ui.showAlert(err.message || 'Gagal menyimpan catatan', 'danger');
        } finally {
          submitBtn.disabled = false;
        }
      });

      // Submit Verifikasi Praktik
      document.getElementById('formVerifikasiPraktik').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('verifUmkmId').value;
        const status = document.getElementById('verifCheckStatus').checked;
        const submitBtn = document.getElementById('btnSubmitVerif');

        submitBtn.disabled = true;
        try {
          await api.post(`/admin/umkm/${id}/verifikasi-praktik`, { status });
          modalVerif.hide();
          ui.showAlert('Status verifikasi praktik hijau berhasil diperbarui!', 'success');
          await loadData();
        } catch (err) {
          ui.showAlert(err.message || 'Gagal memperbarui verifikasi', 'danger');
        } finally {
          submitBtn.disabled = false;
        }
      });

      await loadData();
    });
  </script>
</body>
</html>
>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f
