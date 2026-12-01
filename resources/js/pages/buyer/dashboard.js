/**
 * Skrip halaman: /buyer/dashboard
 * (dipindah dari <script> inline di resources/views/buyer/dashboard.blade.php)
 */

document.addEventListener('DOMContentLoaded', async () => {
  if (!ui.initDashboard()) return;

  try {
    const res = await api.get('/buyer/peluang-bisnis');
    const list = res.data || [];

    const totalRfq = list.length;
    const openRfq = list.filter(p => p.status === 'terbuka').length;
    let totalMinat = 0;
    list.forEach(p => {
      totalMinat += (p.minat ? p.minat.length : (p.minat_count || 0));
    });

    document.getElementById('statTotalRfq').innerText = totalRfq;
    document.getElementById('statOpenRfq').innerText = openRfq;
    document.getElementById('statTotalMinat').innerText = totalMinat;

    // Render recent RFQs
    const tbody = document.getElementById('recentRfqTableBody');
    if (!list.length) {
      tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">Belum ada RFQ. Klik "Buat RFQ Baru" untuk mempublikasikan kebutuhan.</td></tr>';
      return;
    }

    tbody.innerHTML = list.slice(0, 5).map(p => {
      const count = p.minat ? p.minat.length : (p.minat_count || 0);

      return `
        <tr>
          <td>
            <div class="fw-bold text-navy">${p.judul}</div>
            <small class="text-muted">${p.jumlah_kebutuhan || '-'}</small>
          </td>
          <td><span class="badge bg-light text-dark border text-capitalize">${p.kategori_target || 'Semua'}</span></td>
          <td><span class="badge bg-info bg-opacity-10 text-info border">${count} UMKM</span></td>
          <td class="text-end">${ui.renderBadge(p.status)}</td>
        </tr>
      `;
    }).join('');

  } catch (err) {
    console.error('Error load buyer dashboard:', err);
    ui.showAlert(err.message || 'Gagal memuat dashboard buyer', 'danger');
  }
});
