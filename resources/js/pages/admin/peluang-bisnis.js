/**
 * Skrip halaman: /admin/peluang-bisnis
 * (dipindah dari <script> inline di resources/views/admin/peluang-bisnis.blade.php)
 */

document.addEventListener('DOMContentLoaded', async () => {
  if (!ui.initDashboard()) return;

  let allPeluang = [];
  const modalPeminat = new bootstrap.Modal(document.getElementById('modalPeminat'));

  async function loadPeluang() {
    try {
      const res = await api.get('/admin/peluang-bisnis');
      allPeluang = res.data || [];
      document.getElementById('totalPeluangText').innerText = `Total: ${allPeluang.length} Pengadaan`;
      renderTable();
    } catch (err) {
      ui.showAlert(err.message || 'Gagal memuat peluang bisnis', 'danger');
    }
  }

  function renderTable() {
    const query = document.getElementById('searchInput').value.toLowerCase().trim();
    const statusFilter = document.getElementById('filterStatus').value;

    const filtered = allPeluang.filter(p => {
      const creator = p.creator || {};
      const creatorName = (creator.nama || creator.name || '').toLowerCase();
      const matchQuery = !query || p.judul.toLowerCase().includes(query) || creatorName.includes(query);
      const matchStatus = !statusFilter || p.status === statusFilter;
      return matchQuery && matchStatus;
    });

    const tbody = document.getElementById('peluangTableBody');
    if (!filtered.length) {
      tbody.innerHTML = `
        <tr>
          <td colspan="7" class="text-center py-5 text-muted">Tidak ada data RFQ yang cocok.</td>
        </tr>
      `;
      return;
    }

    tbody.innerHTML = filtered.map(p => {
      const creator = p.creator || {};
      const creatorName = creator.nama || creator.name || 'Mitra Buyer';
      const peminatCount = p.peminat_count || (p.peminat ? p.peminat.length : 0);

      return `
        <tr>
          <td>
            <div class="fw-bold text-navy">${p.judul}</div>
            <small class="text-secondary d-block text-truncate" style="max-width: 250px;">${p.deskripsi ? p.deskripsi : '-'}</small>
          </td>
          <td>
            <div class="fw-semibold text-navy">${creatorName}</div>
            <small class="text-muted">${creator.email || '-'}</small>
          </td>
          <td><span class="badge bg-light text-dark border">${p.kategori?.nama_kategori || 'Semua Sektor'}</span></td>
          <td>
            <div class="small fw-bold text-dark">${p.target_volume || '-'}</div>
            <small class="text-secondary">${p.kapasitas || '-'}</small>
          </td>
          <td>
            <button class="btn btn-sm btn-kadin-outline py-1 px-2 btn-view-peminat" data-id="${p.id}" data-judul="${p.judul.replace(/"/g, '&quot;')}" data-buyer="${creatorName.replace(/"/g, '&quot;')}">
              <i class="bi bi-people-fill text-warning me-1"></i> ${peminatCount} UMKM
            </button>
          </td>
          <td>${ui.renderBadge(p.status)}</td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-secondary py-1 px-2 btn-toggle-status" data-id="${p.id}" data-status="${p.status}">
              <i class="bi bi-power me-1"></i> ${p.status === 'terbuka' ? 'Tutup' : 'Buka'}
            </button>
          </td>
        </tr>
      `;
    }).join('');

    // Bind View Peminat
    document.querySelectorAll('.btn-view-peminat').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-id');
        const item = allPeluang.find(p => p.id == id);
        if (!item) return;

        document.getElementById('detailJudulRfq').innerText = item.judul;
        document.getElementById('detailBuyerRfq').innerText = `Buyer: ${btn.getAttribute('data-buyer')}`;
        renderPeminatList(item.peminat || []);
        modalPeminat.show();
      });
    });

    // Bind Toggle Status
    document.querySelectorAll('.btn-toggle-status').forEach(btn => {
      btn.addEventListener('click', async () => {
        const id = btn.getAttribute('data-id');
        const currentStatus = btn.getAttribute('data-status');
        const newStatus = currentStatus === 'terbuka' ? 'ditutup' : 'terbuka';

        try {
          await api.post(`/admin/peluang-bisnis/${id}/status`, { status: newStatus });
          ui.showAlert(`Status RFQ berhasil diubah menjadi ${newStatus}!`, 'success');
          await loadPeluang();
        } catch (err) {
          ui.showAlert(err.message || 'Gagal mengubah status', 'danger');
        }
      });
    });
  }

  function renderPeminatList(minatList) {
    const tbody = document.getElementById('peminatTableBody');
    if (!minatList.length) {
      tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">Belum ada UMKM yang menyatakan minat pada pengadaan ini.</td></tr>';
      return;
    }

    tbody.innerHTML = minatList.map(m => {
      const umkm = m.umkm || {};
      const levelBadge = ui.renderLestariBadge(umkm.skor_lestari_level || 'bronze', umkm.skor_lestari || 0);
      const cleanWa = (umkm.kontak_wa || '').replace(/[^0-9]/g, '');

      return `
        <tr>
          <td>
            <div class="fw-bold text-navy">${umkm.nama_usaha || '-'}</div>
            <small class="text-secondary"><i class="bi bi-person me-1"></i>${umkm.user?.nama || umkm.user?.name || '-'}</small>
          </td>
          <td>${levelBadge}</td>
          <td>
            <a href="https://wa.me/${cleanWa}" target="_blank" class="text-success text-decoration-none fw-semibold small">
              <i class="bi bi-whatsapp me-1"></i>${umkm.kontak_wa || '-'}
            </a>
          </td>
          <td style="max-width: 200px;"><span class="small text-dark">${m.catatan || '-'}</span></td>
          <td><small class="text-muted">${ui.formatDate(m.created_at)}</small></td>
        </tr>
      `;
    }).join('');
  }

  // Filter listeners
  document.getElementById('searchInput').addEventListener('input', renderTable);
  document.getElementById('filterStatus').addEventListener('change', renderTable);

  await loadPeluang();
});
