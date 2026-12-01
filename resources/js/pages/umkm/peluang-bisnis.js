/**
 * Skrip halaman: /umkm/peluang-bisnis
 * (dipindah dari <script> inline di resources/views/umkm/peluang-bisnis.blade.php)
 */

document.addEventListener('DOMContentLoaded', async () => {
  if (!ui.initDashboard()) return;

  const user = auth.getUser();
  let allPeluang = [];
  const modalMinat = new bootstrap.Modal(document.getElementById('modalMinat'));

  // Load Categories
  try {
    const catRes = await api.get('/publik/kategori-produk');
    const categories = catRes.data || [];
    const katSelect = document.getElementById('filterKategori');
    katSelect.innerHTML = '<option value="">Semua Sektor Kategori</option>' + 
      categories.map(c => `<option value="${c.id}">${c.nama_kategori}</option>`).join('');
  } catch (err) {
    console.error('Error load categories:', err);
  }

  async function loadPeluang() {
    try {
      const res = await api.get('/umkm/peluang-bisnis');
      allPeluang = res.data || [];
      updateStats();
      renderPeluangList();
    } catch (err) {
      console.error('Error load peluang:', err);
      ui.showAlert(err.message || 'Gagal memuat peluang bisnis', 'danger');
    }
  }

  function updateStats() {
    const total = allPeluang.length;
    const minatCount = allPeluang.filter(p => p.is_interested).length;
    const sektorSet = new Set(allPeluang.map(p => p.kategori_produk_id).filter(Boolean));

    document.getElementById('statTotalPeluang').innerText = total;
    document.getElementById('statMinatSaya').innerText = minatCount;
    document.getElementById('statSektorAktif').innerText = sektorSet.size || (total > 0 ? 1 : 0);
  }

  function renderPeluangList() {
    const query = document.getElementById('searchInput').value.toLowerCase().trim();
    const katFilter = document.getElementById('filterKategori').value;
    const minatFilter = document.getElementById('filterMinatStatus').value;

    const filtered = allPeluang.filter(p => {
      const creatorName = (p.creator?.nama || p.creator?.name || '').toLowerCase();
      const matchQuery = !query || 
        p.judul.toLowerCase().includes(query) || 
        (p.deskripsi && p.deskripsi.toLowerCase().includes(query)) ||
        creatorName.includes(query);

      const matchKat = !katFilter || (p.kategori_produk_id && p.kategori_produk_id.toString() === katFilter);

      let matchMinat = true;
      if (minatFilter === 'belum') {
        matchMinat = !p.is_interested;
      } else if (minatFilter === 'sudah') {
        matchMinat = !!p.is_interested;
      }

      return matchQuery && matchKat && matchMinat;
    });

    const container = document.getElementById('peluangListContainer');
    if (!filtered.length) {
      container.innerHTML = `
        <div class="col-12 text-center py-5">
          <div class="rounded-circle bg-light d-inline-flex p-4 text-muted mb-3">
            <i class="bi bi-inbox fs-1"></i>
          </div>
          <h5 class="fw-bold text-navy mb-1">Tidak Ada Peluang Pengadaan yang Sesuai</h5>
          <p class="text-secondary small">Coba ubah kata kunci pencarian atau reset filter untuk melihat peluang lainnya.</p>
        </div>
      `;
      return;
    }

    container.innerHTML = filtered.map(p => {
      const isMinat = p.is_interested;
      const creator = p.creator || {};
      const creatorDisplayName = creator.nama || creator.name || 'Mitra Buyer KADIN';
      const kategoriNama = p.kategori?.nama_kategori || 'Semua Sektor';
      const peminatCount = p.peminat_count || 0;

      return `
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 border rounded-3 shadow-xs bg-white d-flex flex-column hover-shadow transition">
            <div class="p-4 d-flex flex-column flex-grow-1">
              
              <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-2 py-1">
                  <i class="bi bi-tag-fill me-1"></i>${kategoriNama}
                </span>
                <span class="badge bg-light text-secondary border px-2 py-1 small">
                  <i class="bi bi-people-fill text-warning me-1"></i> ${peminatCount} UMKM Tertarik
                </span>
              </div>

              <h5 class="fw-bold text-navy mb-2" style="font-size: 1.05rem; line-height: 1.4;">${p.judul}</h5>
              
              <div class="small text-muted mb-3 d-flex align-items-center gap-1">
                <i class="bi bi-building text-warning"></i>
                <span class="fw-semibold text-dark">${creatorDisplayName}</span>
              </div>

              <p class="text-secondary small mb-3 flex-grow-1" style="line-height: 1.5;">
                ${p.deskripsi ? (p.deskripsi.length > 150 ? p.deskripsi.substring(0, 150) + '...' : p.deskripsi) : '-'}
              </p>

              <div class="p-3 bg-light rounded-3 border mb-3 small">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <span class="text-muted"><i class="bi bi-box-seam me-1"></i>Volume Target:</span>
                  <span class="fw-bold text-navy">${p.target_volume || 'Sesuai kesepakatan'}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                  <span class="text-muted"><i class="bi bi-clock-history me-1"></i>Kapasitas/Waktu:</span>
                  <span class="fw-bold text-primary">${p.kapasitas || 'Fleksibel'}</span>
                </div>
              </div>

              <div class="mt-auto">
                ${isMinat ? `
                  <button class="btn btn-success btn-sm w-100 d-flex align-items-center justify-content-center gap-1 disabled" disabled>
                    <i class="bi bi-check-circle-fill"></i> Minat Sudah Dikirim
                  </button>
                ` : `
                  <button class="btn btn-kadin-gold btn-sm w-100 d-flex align-items-center justify-content-center gap-1 btn-ajukan-minat" 
                          data-id="${p.id}" 
                          data-judul="${p.judul.replace(/"/g, '&quot;')}" 
                          data-buyer="${creatorDisplayName.replace(/"/g, '&quot;')}">
                    <i class="bi bi-send-check"></i> Nyatakan Minat
                  </button>
                `}
              </div>

            </div>
          </div>
        </div>
      `;
    }).join('');

    // Bind button ajukan minat
    document.querySelectorAll('.btn-ajukan-minat').forEach(btn => {
      btn.addEventListener('click', () => {
        document.getElementById('minatPeluangId').value = btn.getAttribute('data-id');
        document.getElementById('minatJudulPeluang').innerText = btn.getAttribute('data-judul');
        document.getElementById('minatBuyerNama').innerText = btn.getAttribute('data-buyer');
        document.getElementById('minatCatatan').value = '';
        modalMinat.show();
      });
    });
  }

  // Filter listeners
  document.getElementById('searchInput').addEventListener('input', renderPeluangList);
  document.getElementById('filterKategori').addEventListener('change', renderPeluangList);
  document.getElementById('filterMinatStatus').addEventListener('change', renderPeluangList);
  
  document.getElementById('btnResetFilter').addEventListener('click', () => {
    document.getElementById('searchInput').value = '';
    document.getElementById('filterKategori').value = '';
    document.getElementById('filterMinatStatus').value = 'all';
    renderPeluangList();
  });

  // Submit Form Minat
  document.getElementById('formMinat').addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = document.getElementById('minatPeluangId').value;
    const catatan = document.getElementById('minatCatatan').value.trim();
    const submitBtn = document.getElementById('btnSubmitMinat');

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengirim...';

    try {
      await api.post(`/umkm/peluang-bisnis/${id}/minat`, { catatan });
      modalMinat.hide();
      ui.showAlert('Pernyataan minat Anda berhasil dikirimkan kepada Buyer!', 'success');
      await loadPeluang();
    } catch (err) {
      ui.showAlert(err.message || 'Gagal mengirim minat', 'danger');
    } finally {
      submitBtn.disabled = false;
      submitBtn.innerHTML = '<i class="bi bi-send me-1"></i> Kirim Pernyataan Minat';
    }
  });

  await loadPeluang();
});
