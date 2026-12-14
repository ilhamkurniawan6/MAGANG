<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Foto Kegiatan - Administrator KADIN Hub</title>
  @include('partials.favicon')
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  @vite(['resources/css/kadin.css', 'resources/js/app.js'])
</head>
<body>

  <div class="dashboard-wrapper">
    <div id="sidebar-container"></div>

    <div class="dashboard-main">
      <div id="topbar-container"></div>

      <main class="dashboard-content">
        <div id="alert-container"></div>

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Kelola Foto Kegiatan Beranda</h1>
            <p class="text-secondary small mb-0">Unggah dan atur foto dokumentasi kegiatan KADIN yang tampil pada slideshow halaman utama.</p>
          </div>
          <div class="d-flex gap-2">
            <a href="/" target="_blank" class="btn btn-kadin-outline btn-sm d-flex align-items-center gap-1">
              <i class="bi bi-eye"></i> Lihat Beranda
            </a>
            <button type="button" class="btn btn-kadin-gold btn-sm px-3 d-flex align-items-center gap-1" onclick="bukaModalTambah()">
              <i class="bi bi-plus-circle"></i> Tambah Foto Kegiatan
            </button>
          </div>
        </div>

        <div class="alert alert-info d-flex align-items-center gap-3 mb-4 shadow-xs" role="alert">
          <i class="bi bi-images fs-4 text-primary"></i>
          <div class="small">
            Foto yang berstatus <strong>Aktif</strong> akan otomatis tampil berurutan di latar belakang beranda (diurutkan dari angka <em>Urutan</em> terkecil). File tersimpan di MinIO/Storage.
          </div>
        </div>

        <div class="row g-4" id="fotoGridContainer">
          <div class="col-12 text-center py-5">
            <div class="spinner-border text-navy"></div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Modal Tambah / Edit Foto Kegiatan -->
  <div class="modal fade" id="fotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <form id="fotoForm">
          <div class="modal-header">
            <h5 class="modal-title fw-bold text-navy" id="modalTitle">Tambah Foto Kegiatan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <input type="hidden" id="editFotoId">

            <div class="row g-3">
              <div class="col-md-8">
                <label class="form-label small fw-semibold text-secondary">Judul Kegiatan <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="fotoJudul" required placeholder="Contoh: Rapat Koordinasi UMKM Binaan KADIN">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold text-secondary">Urutan Tampil</label>
                <input type="number" class="form-control" id="fotoUrutan" min="0" max="999" value="1">
              </div>

              <div class="col-12">
                <label class="form-label small fw-semibold text-secondary">Keterangan Singkat (Opsional)</label>
                <textarea class="form-control" id="fotoKeterangan" rows="2" maxlength="500" placeholder="Keterangan singkat atau lokasi/tanggal kegiatan..."></textarea>
              </div>

              <div class="col-md-8">
                <label class="form-label small fw-semibold text-secondary">
                  File Foto <span class="text-danger" id="fotoRequiredMark">*</span>
                </label>
                <input type="file" class="form-control" id="fotoFile" accept="image/jpeg,image/png,image/webp">
                <small class="text-muted" style="font-size: 0.75rem;">Disarankan foto landscape resolusi minimal 1024px (JPG/PNG/WebP, maks. 4MB).</small>
              </div>

              <div class="col-md-4 d-flex align-items-end">
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" role="switch" id="fotoAktif" checked>
                  <label class="form-check-label small fw-semibold text-navy" for="fotoAktif">Tampilkan di Beranda</label>
                </div>
              </div>

              <div class="col-12 d-none" id="previewWrapper">
                <label class="form-label small fw-semibold text-secondary">Pratinjau Foto</label>
                <div class="border rounded-3 overflow-hidden bg-light text-center" style="max-height: 240px;">
                  <img id="fotoPreview" src="" alt="Pratinjau foto kegiatan" class="w-100" style="max-height: 240px; object-fit: cover;">
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" id="saveFotoBtn" class="btn btn-kadin-primary btn-sm px-4">
              Simpan Foto
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    let modalInstance = null;
    let fotoList = [];

    function escapeHtml(str) {
      return String(str ?? '').replace(/[&<>"']/g, (ch) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
      })[ch]);
    }

    document.addEventListener('DOMContentLoaded', () => {
      if (!auth.guard(['admin'])) return;

      document.getElementById('sidebar-container').innerHTML = ui.renderDashboardSidebar('foto-kegiatan');
      document.getElementById('topbar-container').innerHTML = ui.renderDashboardTopbar('Foto Kegiatan Beranda');
      modalInstance = new bootstrap.Modal(document.getElementById('fotoModal'));

      document.getElementById('fotoFile').addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
          document.getElementById('fotoPreview').src = ev.target.result;
          document.getElementById('previewWrapper').classList.remove('d-none');
        };
        reader.readAsDataURL(file);
      });

      document.getElementById('fotoForm').addEventListener('submit', submitFotoForm);
      loadFotoList();
    });

    async function loadFotoList() {
      const container = document.getElementById('fotoGridContainer');
      container.innerHTML = '<div class="col-12 text-center py-5"><div class="spinner-border text-navy"></div></div>';

      try {
        const res = await api.get('/admin/foto-kegiatan');
        fotoList = res.data || [];

        if (fotoList.length === 0) {
          container.innerHTML = `
            <div class="col-12">
              <div class="card-clean p-5 text-center text-muted">
                <i class="bi bi-images fs-1 d-block mb-2 opacity-50"></i>
                <h6 class="fw-bold text-navy mb-1">Belum ada foto kegiatan yang diunggah</h6>
                <p class="small mb-3">Saat ini beranda masih memakai foto bawaan. Klik tombol <strong>Tambah Foto Kegiatan</strong> untuk mengelola slideshow langsung dari sini.</p>
                <button type="button" class="btn btn-kadin-gold btn-sm px-3" onclick="bukaModalTambah()">
                  <i class="bi bi-plus-circle me-1"></i> Tambah Foto Pertama
                </button>
              </div>
            </div>
          `;
          return;
        }

        container.innerHTML = fotoList.map(item => `
          <div class="col-md-6 col-xl-4">
            <div class="card-clean h-100 d-flex flex-column overflow-hidden">
              <div class="position-relative bg-light" style="height: 200px;">
                <img src="${escapeHtml(item.foto_url)}" alt="${escapeHtml(item.judul)}"
                     class="w-100 h-100 object-fit-cover"
                     onerror="this.src='/images/kegiatan/kegiatan-2.jpg'; this.classList.add('opacity-50');">
                <span class="position-absolute top-0 start-0 m-2 badge bg-dark bg-opacity-75">
                  Urutan #${item.urutan}
                </span>
                <span class="position-absolute top-0 end-0 m-2 badge ${item.is_aktif ? 'bg-success' : 'bg-secondary'}">
                  ${item.is_aktif ? 'Aktif' : 'Nonaktif'}
                </span>
              </div>
              <div class="p-3 d-flex flex-column flex-grow-1">
                <h6 class="fw-bold text-navy mb-1">${escapeHtml(item.judul)}</h6>
                <p class="small text-secondary mb-3 flex-grow-1">${escapeHtml(item.keterangan || 'Tidak ada keterangan.')}</p>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top gap-2">
                  <button type="button" class="btn btn-sm ${item.is_aktif ? 'btn-outline-secondary' : 'btn-outline-success'}" onclick="toggleFoto(${item.id})">
                    <i class="bi ${item.is_aktif ? 'bi-eye-slash' : 'bi-eye'} me-1"></i>
                    ${item.is_aktif ? 'Nonaktifkan' : 'Aktifkan'}
                  </button>
                  <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="bukaModalEdit(${item.id})" title="Edit">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusFoto(${item.id})" title="Hapus">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        `).join('');
      } catch (err) {
        console.error('Error load foto kegiatan:', err);
        container.innerHTML = '<div class="col-12 text-center py-4 text-danger">Gagal memuat daftar foto kegiatan.</div>';
      }
    }

    function bukaModalTambah() {
      document.getElementById('editFotoId').value = '';
      document.getElementById('modalTitle').innerText = 'Tambah Foto Kegiatan';
      document.getElementById('fotoForm').reset();
      document.getElementById('fotoUrutan').value = fotoList.length + 1;
      document.getElementById('fotoAktif').checked = true;
      document.getElementById('fotoFile').required = true;
      document.getElementById('fotoRequiredMark').classList.remove('d-none');
      document.getElementById('previewWrapper').classList.add('d-none');
      document.getElementById('fotoPreview').src = '';
      modalInstance.show();
    }

    function bukaModalEdit(id) {
      const item = fotoList.find(x => x.id === id);
      if (!item) return;

      document.getElementById('editFotoId').value = item.id;
      document.getElementById('modalTitle').innerText = 'Edit Foto Kegiatan';
      document.getElementById('fotoJudul').value = item.judul || '';
      document.getElementById('fotoKeterangan').value = item.keterangan || '';
      document.getElementById('fotoUrutan').value = item.urutan ?? 0;
      document.getElementById('fotoAktif').checked = !!item.is_aktif;
      document.getElementById('fotoFile').value = '';
      document.getElementById('fotoFile').required = false;
      document.getElementById('fotoRequiredMark').classList.add('d-none');

      if (item.foto_url) {
        document.getElementById('fotoPreview').src = item.foto_url;
        document.getElementById('previewWrapper').classList.remove('d-none');
      } else {
        document.getElementById('previewWrapper').classList.add('d-none');
      }

      modalInstance.show();
    }

    async function submitFotoForm(e) {
      e.preventDefault();
      const id = document.getElementById('editFotoId').value;
      const btn = document.getElementById('saveFotoBtn');
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';

      const formData = new FormData();
      formData.append('judul', document.getElementById('fotoJudul').value.trim());
      formData.append('keterangan', document.getElementById('fotoKeterangan').value.trim());
      formData.append('urutan', document.getElementById('fotoUrutan').value || 0);
      formData.append('is_aktif', document.getElementById('fotoAktif').checked ? '1' : '0');

      const fileInput = document.getElementById('fotoFile');
      if (fileInput.files.length > 0) {
        formData.append('foto', fileInput.files[0]);
      }

      try {
        if (id) {
          formData.append('_method', 'PUT');
          await api.post(`/admin/foto-kegiatan/${id}`, formData);
          ui.showAlert('Foto kegiatan berhasil diperbarui.', 'success');
        } else {
          await api.post('/admin/foto-kegiatan', formData);
          ui.showAlert('Foto kegiatan berhasil diunggah ke storage.', 'success');
        }
        modalInstance.hide();
        loadFotoList();
      } catch (err) {
        console.error('Error simpan foto kegiatan:', err);
        let msg = err.message || 'Gagal menyimpan foto kegiatan.';
        if (err.errors) {
          msg = Object.values(err.errors).flat().join(' ');
        }
        ui.toast(msg, 'danger');
      } finally {
        btn.disabled = false;
        btn.innerHTML = 'Simpan Foto';
      }
    }

    async function toggleFoto(id) {
      try {
        const res = await api.patch(`/admin/foto-kegiatan/${id}/toggle`);
        ui.toast(res.message || 'Status foto diperbarui.', 'success');
        loadFotoList();
      } catch (err) {
        console.error('Error toggle foto:', err);
        ui.toast(err.message || 'Gagal mengubah status foto.', 'danger');
      }
    }

    async function hapusFoto(id) {
      if (!(await ui.confirm('Hapus foto kegiatan ini secara permanen?', {
        title: 'Hapus Foto Kegiatan',
        confirmText: 'Ya, hapus',
        variant: 'danger'
      }))) return;

      try {
        await api.delete(`/admin/foto-kegiatan/${id}`);
        ui.showAlert('Foto kegiatan berhasil dihapus.', 'success');
        loadFotoList();
      } catch (err) {
        console.error('Error hapus foto:', err);
        ui.toast(err.message || 'Gagal menghapus foto kegiatan.', 'danger');
      }
    }
  </script>
</body>
</html>
