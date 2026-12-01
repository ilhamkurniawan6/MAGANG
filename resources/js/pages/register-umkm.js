/**
 * Skrip halaman: /register-umkm
 * (dipindah dari <script> inline di resources/views/register-umkm.blade.php)
 */

document.addEventListener('DOMContentLoaded', async () => {
  // Load Kategori UMKM
  try {
    const res = await api.get('/publik/kategori-umkm');
    const select = document.getElementById('kategoriId');
    if (res.data) {
      res.data.forEach(k => {
        const opt = document.createElement('option');
        opt.value = k.id;
        opt.textContent = k.nama_kategori;
        select.appendChild(opt);
      });
    }
  } catch (err) {
    console.warn('Kategori UMKM load error:', err);
  }

  document.getElementById('registerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mendaftarkan...';

    const payload = {
      nama: document.getElementById('namaPemilik').value,
      email: document.getElementById('email').value,
      password: document.getElementById('password').value,
      no_wa: document.getElementById('noWa').value,
      nama_usaha: document.getElementById('namaUsaha').value,
      kategori_id: document.getElementById('kategoriId').value,
      alamat: document.getElementById('alamat').value,
      kontak_wa: document.getElementById('kontakWaUsaha').value,
      email_usaha: document.getElementById('emailUsaha').value || null,
      deskripsi: document.getElementById('deskripsi').value || null
    };

    try {
      const res = await auth.registerUmkm(payload);
      ui.showAlert('Pendaftaran UMKM berhasil! Anda dapat langsung login untuk memantau status verifikasi.', 'success');

      setTimeout(() => {
        window.location.href = '/login';
      }, 2000);

    } catch (err) {
      console.error('Registration error:', err);
      let msg = err.message || 'Gagal melakukan pendaftaran.';
      if (err.errors) {
        msg = Object.values(err.errors).flat().join('<br>');
      }
      ui.showAlert(msg, 'danger');
      btn.disabled = false;
      btn.innerHTML = 'Kirim Pendaftaran UMKM <i class="bi bi-arrow-right ms-1"></i>';
    }
  });
});
