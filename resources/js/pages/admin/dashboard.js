/**
 * Skrip halaman: /admin/dashboard
 * (dipindah dari <script> inline di resources/views/admin/dashboard.blade.php)
 */

document.addEventListener('DOMContentLoaded', async () => {
  if (!ui.initDashboard()) return;
  document.getElementById('currentDate').innerText = ui.formatDate(new Date());

  try {
    const res = await api.get('/admin/dashboard');
    const d = res.data;

    document.getElementById('statUmkmPending').innerText = d.umkm_stats?.pending || 0;
    document.getElementById('statUmkmVerified').innerText = d.umkm_stats?.verified || 0;
    document.getElementById('statProdukPending').innerText = d.produk_stats?.menunggu_moderasi || 0;

    // Load Program count
    try {
      const pRes = await api.get('/admin/program');
      document.getElementById('statProgramAktif').innerText = (pRes.data || []).length;
    } catch (e) {
      document.getElementById('statProgramAktif').innerText = '0';
    }

    // Recent UMKM
    const tbUmkm = document.getElementById('tableUmkmRecent');
    if (d.recent_umkm && d.recent_umkm.length > 0) {
      tbUmkm.innerHTML = d.recent_umkm.map(u => `
        <tr>
          <td>
            <div class="fw-semibold text-navy">${u.nama_usaha}</div>
            <small class="text-secondary">${u.kontak_wa || '-'}</small>
          </td>
          <td><small>${u.kategori?.nama_kategori || '-'}</small></td>
          <td>${ui.renderBadge(u.status_verifikasi)}</td>
          <td class="text-end">
            <a href="/admin/verifikasi-umkm?id=${u.id}" class="btn btn-sm btn-kadin-primary py-1 px-2" style="font-size: 0.78rem;">Periksa</a>
          </td>
        </tr>
      `).join('');
    } else {
      tbUmkm.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">Tidak ada data UMKM terbaru.</td></tr>';
    }

    // Recent Produk
    const tbProd = document.getElementById('tableProdukRecent');
    if (d.recent_produk && d.recent_produk.length > 0) {
      tbProd.innerHTML = d.recent_produk.map(p => `
        <tr>
          <td>
            <div class="fw-semibold text-navy text-truncate" style="max-width: 140px;">${p.nama_produk}</div>
            <small class="text-secondary">${p.kategori?.nama_kategori || '-'}</small>
          </td>
          <td><small class="text-truncate d-inline-block" style="max-width: 120px;">${p.umkm?.nama_usaha || '-'}</small></td>
          <td><small class="fw-bold text-navy">${ui.formatRupiah(p.harga)}</small></td>
          <td class="text-end">${ui.renderBadge(p.status)}</td>
        </tr>
      `).join('');
    } else {
      tbProd.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">Tidak ada pengajuan produk baru.</td></tr>';
    }

  } catch (err) {
    console.error('Error load admin dashboard:', err);
    ui.showAlert('Gagal memuat statistik dashboard.', 'danger');
  }
});
