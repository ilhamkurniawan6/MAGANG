/**
 * Skrip halaman: /admin/moderasi-produk
 * (dipindah dari <script> inline di resources/views/admin/moderasi-produk.blade.php)
 */

let currentFilterStatus = '';
let selectedProdukId = null;
let modalInstance = null;

document.addEventListener('DOMContentLoaded', () => {
  if (!ui.initDashboard()) return;
  modalInstance = new bootstrap.Modal(document.getElementById('moderasiModal'));

  const urlParams = new URLSearchParams(window.location.search);
  const statusParam = urlParams.get('status') || '';
  if (statusParam) {
    currentFilterStatus = statusParam;
    document.querySelectorAll('.btn-group button').forEach(b => {
      b.classList.toggle('active', b.dataset.filter === statusParam);
    });
  }

  loadProdukList();
});

function filterStatus(status, btn) {
  currentFilterStatus = status;
  document.querySelectorAll('.btn-group button').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  loadProdukList();
}

async function loadProdukList() {
  const tbody = document.getElementById('produkTableBody');
  tbody.innerHTML = '<tr><td colspan="8" class="text-center py-5"><div class="spinner-border text-navy"></div></td></tr>';

  const q = document.getElementById('searchInput').value;
  const params = new URLSearchParams({
    ...(currentFilterStatus ? { status: currentFilterStatus } : {}),
    ...(q ? { q } : {})
  });

  try {
    const res = await api.get(`/admin/produk?${params.toString()}`);
    const list = res.data || [];

    if (list.length === 0) {
      tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada produk ditemukan.</td></tr>';
      return;
    }

    tbody.innerHTML = list.map((p, i) => `
      <tr>
        <td class="fw-semibold text-muted">${i + 1}</td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <div class="rounded bg-light d-flex align-items-center justify-content-center overflow-hidden flex-shrink-0" style="width: 44px; height: 44px;">
              ${p.foto_produk ? 
                `<img src="${p.foto_url || p.foto_produk}" class="w-100 h-100 object-fit-cover">` : 
                `<i class="bi bi-image text-muted"></i>`
              }
            </div>
            <div>
              <div class="fw-bold text-navy">${p.nama_produk}</div>
            </div>
          </div>
        </td>
        <td>
          <div class="fw-semibold text-navy">${p.umkm?.nama_usaha || '-'}</div>
          <small class="text-secondary">${p.umkm?.kontak_wa || '-'}</small>
        </td>
        <td><span class="badge bg-light text-dark border">${p.kategori?.nama_kategori || '-'}</span></td>
        <td><span class="fw-bold text-navy">${ui.formatRupiah(p.harga)}</span></td>
        <td>${ui.renderBadge(p.status)}</td>
        <td><small class="text-muted">${ui.formatDate(p.created_at)}</small></td>
        <td class="text-end">
          <button class="btn btn-sm btn-kadin-primary" onclick="bukaModalModerasi(${p.id})">
            <i class="bi bi-search me-1"></i> Tinjau & Aksi
          </button>
        </td>
      </tr>
    `).join('');

  } catch (err) {
    console.error('Error load produk admin:', err);
    tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-danger">Gagal memuat data produk.</td></tr>';
  }
}

async function bukaModalModerasi(id) {
  selectedProdukId = id;
  modalInstance.show();
  const body = document.getElementById('modalDetailBody');
  body.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-navy"></div></div>';

  try {
    const res = await api.get(`/admin/produk/${id}`);
    const p = res.data;

    body.innerHTML = `
      <div class="row g-4">
        <div class="col-md-5">
          <div class="card-clean p-2 bg-light text-center">
            ${p.foto_produk ? 
              `<img src="${p.foto_url || p.foto_produk}" class="img-fluid rounded" style="max-height: 250px; object-fit: contain;">` : 
              `<div class="py-5 text-muted"><i class="bi bi-image fs-1 d-block"></i><span>Tidak ada foto</span></div>`
            }
          </div>
        </div>
        <div class="col-md-7">
          <div class="mb-2">${ui.renderBadge(p.status)}</div>
          <h4 class="fw-bold text-navy mb-1">${p.nama_produk}</h4>
          <div class="h5 fw-bold text-warning mb-3">${ui.formatRupiah(p.harga)}</div>
          
          <div class="small text-secondary mb-1">Kategori: <strong>${p.kategori?.nama_kategori || '-'}</strong></div>
          <div class="small text-secondary mb-3">UMKM: <strong>${p.umkm?.nama_usaha || '-'}</strong> (${p.umkm?.kontak_wa || '-'})</div>

          <label class="small text-secondary fw-semibold">Deskripsi Produk</label>
          <div class="p-2 bg-light rounded border small" style="white-space: pre-line;">${p.deskripsi || 'Tidak ada deskripsi.'}</div>
        </div>
      </div>
    `;
  } catch (err) {
    console.error('Error load detail produk:', err);
    body.innerHTML = '<div class="alert alert-danger">Gagal memuat detail produk.</div>';
  }
}

async function submitModerasi(status) {
  if (!selectedProdukId) return;

  const confirmMsg = status === 'disetujui' 
    ? 'Apakah Anda yakin ingin menyetujui produk ini agar tayang di etalase publik?' 
    : 'Apakah Anda yakin ingin menolak pengajuan produk ini?';

  const setuju = status === 'disetujui';
  const ok = await ui.confirm(confirmMsg, {
    title: setuju ? 'Setujui Produk' : 'Tolak Produk',
    confirmText: setuju ? 'Ya, setujui' : 'Ya, tolak',
    variant: setuju ? 'success' : 'danger'
  });
  if (!ok) return;

  try {
    await api.post(`/admin/produk/${selectedProdukId}/moderasi`, { status });
    ui.showAlert(`Status produk berhasil diubah menjadi ${status}.`, 'success');
    modalInstance.hide();
    loadProdukList();
  } catch (err) {
    console.error('Error submit moderasi:', err);
    ui.toast(err.message || 'Gagal memproses moderasi produk.', 'danger');
  }
}

// Fungsi yang dipanggil dari atribut onclick/onchange di HTML harus global.
Object.assign(window, { bukaModalModerasi, filterStatus, loadProdukList, submitModerasi });
