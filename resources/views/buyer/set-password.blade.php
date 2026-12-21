<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Atur Password - KADIN Digital Hub</title>
  @include('partials.favicon')
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  @vite(['resources/css/kadin.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
  <main class="container py-5" style="max-width: 520px;">
    <section class="card-clean bg-white p-4 p-md-5">
      <h1 class="h4 fw-bold text-navy mb-2">Atur Password Buyer</h1>
      <p class="text-secondary mb-4">Buat password untuk mengaktifkan akun KADIN Digital Hub Anda.</p>
      <div id="passwordAlert" class="alert d-none" role="alert"></div>
      <form id="passwordForm">
        <input type="hidden" id="resetToken" value="{{ request('token') }}">
        <div class="mb-3">
          <label for="buyerEmail" class="form-label">Email</label>
          <input id="buyerEmail" type="email" class="form-control" value="{{ request('email') }}" readonly required>
        </div>
        <div class="mb-3">
          <label for="newPassword" class="form-label">Password baru</label>
          <input id="newPassword" type="password" class="form-control" minlength="8" autocomplete="new-password" required>
        </div>
        <div class="mb-4">
          <label for="confirmPassword" class="form-label">Konfirmasi password</label>
          <input id="confirmPassword" type="password" class="form-control" minlength="8" autocomplete="new-password" required>
        </div>
        <button id="submitPassword" type="submit" class="btn btn-kadin-primary w-100">Simpan Password</button>
      </form>
    </section>
  </main>
  <script>
    document.getElementById('passwordForm').addEventListener('submit', async (event) => {
      event.preventDefault();
      const alert = document.getElementById('passwordAlert');
      const button = document.getElementById('submitPassword');
      const showMessage = (message, type) => {
        alert.textContent = message;
        alert.className = `alert alert-${type}`;
      };

      button.disabled = true;
      try {
        const response = await api.post('/buyer/set-password', {
          email: document.getElementById('buyerEmail').value,
          token: document.getElementById('resetToken').value,
          password: document.getElementById('newPassword').value,
          password_confirmation: document.getElementById('confirmPassword').value,
        });
        showMessage(response.message, 'success');
        document.getElementById('passwordForm').reset();
        setTimeout(() => { window.location.href = '/login'; }, 1800);
      } catch (error) {
        showMessage(error.message || 'Gagal mengatur password. Periksa kembali link dan data Anda.', 'danger');
      } finally {
        button.disabled = false;
      }
    });
  </script>
</body>
</html>
