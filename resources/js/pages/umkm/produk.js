/**
 * Skrip halaman: /umkm/produk
 * (dipindah dari <script> inline di resources/views/umkm/produk.blade.php)
 */

let modalInstance = null;
let kategoriList = [];

document.addEventListener('DOMContentLoaded', async () => {
  if (!ui.initDashboard()) return;
  modalInstance = new bootstrap.Modal(document.getElementById('produkModal'));

  // Load Kategori Produk
  try {
    const katRes = await api.get('/publik/kategori-produk');
    kategoriList = katRes.data || [];
    const select = document.getElementById('kategoriProdukId');
    select.innerHTML = '<option value="">Pilih Kategori...</option>' + 
      kategoriList.map(k => `<option value="${k.id}">${k.nama_kategori}</option>`).join('');
  } catch (e) {
    console.warn('Error load kategori produk:', e);
  }

  loadProdukList();

  // Form Submit
  document.getElementById('produkForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = document.getElementById('editProdukId').value;
    const btn = document.getElementById('saveProdukBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';

    const formData = new FormData();
    formData.append('nama_produk', document.getElementById('namaProduk').value);
    formData.append('kategori_produk_id', document.getElementById('kategoriProdukId').value);
    formData.append('harga', document.getElementById('hargaProduk').value);
    formData.append('deskripsi', document.getElementById('deskripsiProduk').value);

    const fileInput = document.getElementById('fotoProduk');
    if (fileInput.files.length > 0) {
      formData.append('foto_produk', fileInput.files[0]);
    }

    try {
      if (id) {
        // Update
        formData.append('_method', 'PUT');
        await api.post(`/umkm/produk/${id}`, formData);
        ui.showAlert('Produk berhasil diperbarui dan diajukan untuk moderasi.', 'success');
      } else {
        // Create
        await api.post('/umkm/produk', formData);
        ui.showAlert('Produk berhasil ditambahkan dan diajukan untuk moderasi!', 'success');
      }

      modalInstance.hide();
      loadProdukList();
    } catch (err) {
      console.error('Error simpan produk:', err);
      let msg = err.message || 'Gagal menyimpan produk.';
      if (err.errors) {
        msg = Object.values(err.errors).flat().join(' ');
      }
      ui.toast(msg, 'danger');
    } finally {
      btn.disabled = false;
      btn.innerHTML = 'Simpan Produk';
    }
  });
});

async function loadProdukList() {
  const tbody = document.getElementById('produkTableBody');
  tbody.innerHTML = '<tr><td colspan="7" class="text-center py-5"><div class="spinner-border text-navy"></div></td></tr>';

  try {
    const res = await api.get('/umkm/produk');
    const list = res.data || [];

    if (list.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="7" class="text-center py-5 text-muted">
            <i class="bi bi-box-seam fs-1 d-block mb-2 text-secondary opacity-50"></i>
            Belum ada produk yang didaftarkan. Klik tombol <strong>Tambah Produk Baru</strong> di atas.
          </td>
        </tr>
      `;
      return;
    }

    tbody.innerHTML = list.map((p, i) => `
      <tr>
        <td class="fw-semibold text-muted">${i + 1}</td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <div class="rounded bg-light d-flex align-items-center justify-content-center overflow-hidden flex-shrink-0" style="width: 48px; height: 48px;">
              ${p.foto_produk ? 
                `<img src="${p.foto_url || p.foto_produk}" class="w-100 h-100 object-fit-cover">` : 
                `<i class="bi bi-image text-muted"></i>`
              }
            </div>
            <div>
              <div class="fw-bold text-navy">${p.nama_produk}</div>
              <small class="text-muted text-truncate d-block" style="max-width: 200px;">${p.deskripsi || ''}</small>
            </div>
          </div>
        </td>
        <td><span class="badge bg-light text-dark border">${p.kategori?.nama_kategori || '-'}</span></td>
        <td><span class="fw-bold text-navy">${ui.formatRupiah(p.harga)}</span></td>
        <td>${ui.renderBadge(p.status)}</td>
        <td><small class="text-muted">${ui.formatDate(p.updated_at || p.created_at)}</small></td>
        <td class="text-end">
          <div class="btn-group">
            <button class="btn btn-sm btn-outline-secondary py-1 px-2" onclick="editProduk(${p.id})">
              <i class="bi bi-pencil-square"></i>
            </button>
            <button class="btn btn-sm btn-outline-danger py-1 px-2" onclick="hapusProduk(${p.id})">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </td>
      </tr>
    `).join('');

  } catch (err) {
    console.error('Error load produk UMKM:', err);
    tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-danger">Gagal memuat katalog produk.</td></tr>';
  }
}

function bukaModalProduk() {
  document.getElementById('editProdukId').value = '';
  document.getElementById('modalTitle').innerText = 'Tambah Produk Baru';
  document.getElementById('produkForm').reset();
  modalInstance.show();
}

async function editProduk(id) {
  try {
    const res = await api.get(`/umkm/produk/${id}`);
    const p = res.data;

    document.getElementById('editProdukId').value = p.id;
    document.getElementById('modalTitle').innerText = 'Edit Produk';
    document.getElementById('namaProduk').value = p.nama_produk;
    document.getElementById('kategoriProdukId').value = p.kategori_produk_id;
    document.getElementById('hargaProduk').value = Math.floor(p.harga);
    document.getElementById('deskripsiProduk').value = p.deskripsi || '';
    document.getElementById('fotoProduk').value = '';

    modalInstance.show();
  } catch (err) {
    console.error('Error load detail produk:', err);
    ui.toast('Gagal mengambil data produk.', 'danger');
  }
}

async function hapusProduk(id) {
  if (!(await ui.confirm('Apakah Anda yakin ingin menghapus produk ini?', {
    title: 'Hapus Produk', confirmText: 'Ya, hapus', variant: 'danger'
  }))) return;

  try {
    await api.delete(`/umkm/produk/${id}`);
    ui.showAlert('Produk berhasil dihapus.', 'success');
    loadProdukList();
  } catch (err) {
    console.error('Error delete produk:', err);
    ui.toast(err.message || 'Gagal menghapus produk.', 'danger');
  }
}

// Fungsi yang dipanggil dari atribut onclick/onchange di HTML harus global.
Object.assign(window, { bukaModalProduk, editProduk, hapusProduk });
