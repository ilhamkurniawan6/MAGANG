/**
 * Skrip halaman: /admin/verifikasi-umkm
 * (dipindah dari <script> inline di resources/views/admin/verifikasi-umkm.blade.php)
 */

let currentFilterStatus = '';
let selectedUmkmId = null;
let modalInstance = null;

document.addEventListener('DOMContentLoaded', () => {
  if (!ui.initDashboard()) return;
  modalInstance = new bootstrap.Modal(document.getElementById('verifikasiModal'));

  // Check URL param status
  const urlParams = new URLSearchParams(window.location.search);
  const statusParam = urlParams.get('status') || '';
  const idParam = urlParams.get('id');

  if (statusParam) {
    currentFilterStatus = statusParam;
    document.querySelectorAll('.btn-group button').forEach(b => {
      b.classList.toggle('active', b.dataset.filter === statusParam);
    });
  }

  loadUmkmList();

  if (idParam) {
    bukaModalVerifikasi(idParam);
  }
});

function filterStatus(status, btn) {
  currentFilterStatus = status;
  document.querySelectorAll('.btn-group button').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  loadUmkmList();
}

async function loadUmkmList() {
  const tbody = document.getElementById('umkmTableBody');
  tbody.innerHTML = '<tr><td colspan="7" class="text-center py-5"><div class="spinner-border text-navy"></div></td></tr>';

  const q = document.getElementById('searchInput').value;
  const params = new URLSearchParams({
    ...(currentFilterStatus ? { status: currentFilterStatus } : {}),
    ...(q ? { q } : {})
  });

  try {
    const res = await api.get(`/admin/umkm?${params.toString()}`);
    const list = res.data || [];

    if (list.length === 0) {
      tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data UMKM ditemukan.</td></tr>';
      return;
    }

    tbody.innerHTML = list.map((u, i) => `
      <tr>
        <td class="fw-semibold text-muted">${i + 1}</td>
        <td>
          <div class="fw-bold text-navy">${u.nama_usaha}</div>
          <small class="text-secondary"><i class="bi bi-person me-1"></i> ${u.user?.nama || '-'}</small>
        </td>
        <td><span class="badge bg-light text-dark border">${u.kategori?.nama_kategori || '-'}</span></td>
        <td>
          <div class="small fw-semibold text-navy"><i class="bi bi-whatsapp text-success me-1"></i> ${u.kontak_wa || '-'}</div>
          <small class="text-secondary text-truncate d-block" style="max-width: 180px;">${u.alamat || '-'}</small>
        </td>
        <td>${ui.renderBadge(u.status_verifikasi)}</td>
        <td><small class="text-muted">${ui.formatDate(u.created_at)}</small></td>
        <td class="text-end">
          <button class="btn btn-sm btn-kadin-primary" onclick="bukaModalVerifikasi(${u.id})">
            <i class="bi bi-search me-1"></i> Periksa & Aksi
          </button>
        </td>
      </tr>
    `).join('');

  } catch (err) {
    console.error('Error load umkm admin:', err);
    tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-danger">Gagal memuat data UMKM.</td></tr>';
  }
}

async function bukaModalVerifikasi(id) {
  selectedUmkmId = id;
  modalInstance.show();
  const body = document.getElementById('modalDetailBody');
  body.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-navy"></div></div>';

  try {
    const res = await api.get(`/admin/umkm/${id}`);
    const u = res.data;

    body.innerHTML = `
      <div class="row g-3">
        <div class="col-md-6">
          <label class="small text-secondary fw-semibold">Nama Usaha</label>
          <div class="fw-bold text-navy fs-5">${u.nama_usaha}</div>
        </div>
        <div class="col-md-6">
          <label class="small text-secondary fw-semibold">Status Saat Ini</label>
          <div>${ui.renderBadge(u.status_verifikasi)}</div>
        </div>
        <div class="col-md-6">
          <label class="small text-secondary fw-semibold">Sektor Kategori</label>
          <div class="fw-medium">${u.kategori?.nama_kategori || '-'}</div>
        </div>
        <div class="col-md-6">
          <label class="small text-secondary fw-semibold">PIC / Pemilik Akun</label>
          <div class="fw-medium">${u.user?.nama || '-'} (${u.user?.email || '-'})</div>
        </div>
        <div class="col-md-6">
          <label class="small text-secondary fw-semibold">Kontak WhatsApp Resmi</label>
          <div class="fw-medium text-success"><i class="bi bi-whatsapp"></i> ${u.kontak_wa || '-'}</div>
        </div>
        <div class="col-md-6">
          <label class="small text-secondary fw-semibold">Email Usaha</label>
          <div class="fw-medium">${u.email_usaha || '-'}</div>
        </div>
        <div class="col-12">
          <label class="small text-secondary fw-semibold">Alamat Lengkap Workshop / Gerai</label>
          <div class="p-2 bg-light rounded border small">${u.alamat || '-'}</div>
        </div>
        <div class="col-12">
          <label class="small text-secondary fw-semibold">Deskripsi Profil Usaha</label>
          <div class="p-2 bg-light rounded border small" style="white-space: pre-line;">${u.deskripsi || 'Tidak ada deskripsi.'}</div>
        </div>
      </div>
    `;
  } catch (err) {
    console.error('Error load detail umkm:', err);
    body.innerHTML = '<div class="alert alert-danger">Gagal memuat detail UMKM.</div>';
  }
}

async function submitVerifikasi(status) {
  if (!selectedUmkmId) return;

  const confirmMsg = status === 'verified' 
    ? 'Apakah Anda yakin ingin menyetujui (VERIFY) UMKM ini?' 
    : 'Apakah Anda yakin ingin menolak (REJECT) pendaftaran UMKM ini?';

  const verif = status === 'verified';
  const ok = await ui.confirm(confirmMsg, {
    title: verif ? 'Verifikasi UMKM' : 'Tolak UMKM',
    confirmText: verif ? 'Ya, verifikasi' : 'Ya, tolak',
    variant: verif ? 'success' : 'danger'
  });
  if (!ok) return;

  try {
    await api.post(`/admin/umkm/${selectedUmkmId}/verifikasi`, { status_verifikasi: status });
    ui.showAlert(`Berhasil memperbarui status UMKM menjadi ${status}.`, 'success');
    modalInstance.hide();
    loadUmkmList();
  } catch (err) {
    console.error('Error submit verifikasi:', err);
    ui.toast(err.message || 'Gagal memproses verifikasi UMKM.', 'danger');
  }
}

// Fungsi yang dipanggil dari atribut onclick/onchange di HTML harus global.
Object.assign(window, { bukaModalVerifikasi, filterStatus, loadUmkmList, submitVerifikasi });
