/**
 * Skrip halaman: /login
 * (dipindah dari <script> inline di resources/views/login.blade.php)
 */

function fillLogin(email, password) {
  document.getElementById('emailInput').value = email;
  document.getElementById('passwordInput').value = password;
}

document.addEventListener('DOMContentLoaded', () => {
  // Jika sudah login, langsung arahkan ke dashboard yang sesuai
  if (auth.isAuthenticated()) {
    const user = auth.getUser();
    window.location.href = auth.getDashboardUrl(user?.role?.nama_role);
  }

  document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const email = document.getElementById('emailInput').value;
    const password = document.getElementById('passwordInput').value;
    const btn = document.getElementById('submitBtn');

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

    try {
      const res = await auth.login(email, password);
      ui.showAlert('Login berhasil! Mengalihkan ke dashboard...', 'success');

      setTimeout(() => {
        const roleName = res.user?.role?.nama_role;
        window.location.href = auth.getDashboardUrl(roleName);
      }, 800);

    } catch (err) {
      console.error('Login error:', err);
      ui.showAlert(err.message || 'Email atau kata sandi tidak valid.', 'danger');
      btn.disabled = false;
      btn.innerHTML = 'Masuk Sekarang <i class="bi bi-box-arrow-in-right ms-1"></i>';
    }
  });
});

// Fungsi yang dipanggil dari atribut onclick/onchange di HTML harus global.
Object.assign(window, { fillLogin });
