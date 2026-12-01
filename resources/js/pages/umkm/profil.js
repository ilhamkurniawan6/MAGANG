/**
 * Skrip halaman: /umkm/profil
 * (dipindah dari <script> inline di resources/views/umkm/profil.blade.php)
 */

document.addEventListener('DOMContentLoaded', async () => {
  if (!ui.initDashboard()) return;

  // Load Kategori
  try {
    const katRes = await api.get('/publik/kategori-umkm');
    const select = document.getElementById('kategoriId');
    if (katRes.data) {
      katRes.data.forEach(k => {
        const opt = document.createElement('option');
        opt.value = k.id;
        opt.textContent = k.nama_kategori;
        select.appendChild(opt);
      });
    }
  } catch (e) {
    console.warn('Error load kategori umkm:', e);
  }

  // Load UMKM Profile
  try {
    const res = await api.get('/umkm/profil');
    const u = res.data;
    if (u) {
      document.getElementById('namaUsaha').value = u.nama_usaha || '';
      document.getElementById('kategoriId').value = u.kategori_id || '';
      document.getElementById('kontakWa').value = u.kontak_wa || '';
      document.getElementById('emailUsaha').value = u.email_usaha || '';
      document.getElementById('alamat').value = u.alamat || '';
      document.getElementById('deskripsi').value = u.deskripsi || '';
      document.getElementById('badgeStatusHeader').innerHTML = ui.renderBadge(u.status_verifikasi);
    }
  } catch (err) {
    console.error('Error load profil:', err);
    ui.showAlert('Gagal memuat profil UMKM.', 'danger');
  }

  document.getElementById('profilForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('saveBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';

    const payload = {
      nama_usaha: document.getElementById('namaUsaha').value,
      kategori_id: document.getElementById('kategoriId').value,
      kontak_wa: document.getElementById('kontakWa').value,
      email_usaha: document.getElementById('emailUsaha').value || null,
      alamat: document.getElementById('alamat').value,
      deskripsi: document.getElementById('deskripsi').value || null
    };

    try {
      await api.post('/umkm/profil', payload);
      ui.showAlert('Profil usaha berhasil diperbarui!', 'success');
    } catch (err) {
      console.error('Error update profil:', err);
      ui.showAlert(err.message || 'Gagal menyimpan profil.', 'danger');
    } finally {
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-floppy me-1"></i> Simpan Perubahan Profil';
    }
  });
});
