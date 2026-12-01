/**
 * Skrip halaman: /admin/skor-lestari
 * (dipindah dari <script> inline di resources/views/admin/skor-lestari.blade.php)
 */

document.addEventListener('DOMContentLoaded', async () => {
  if (!ui.initDashboard()) return;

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
