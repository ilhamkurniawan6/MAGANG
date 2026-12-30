<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Akun Buyer - Admin MADIKA</title>
  @include('partials.favicon')
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  @vite(['resources/css/kadin.css', 'resources/js/app.js'])
</head>
<body>
  <div class="dashboard-wrapper">
    <div id="sidebar-container"></div>
    <div class="dashboard-main">
      <div id="topbar-container"></div>
      <main class="dashboard-content">
        <div id="alert-container"></div>
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Kelola Akun Buyer</h1>
            <p class="text-secondary small mb-0">Admin membuat akun Buyer. Link pengaturan password akan dikirim ke email Buyer.</p>
          </div>
          <button class="btn btn-kadin-gold btn-sm" id="btnTambahBuyer">
            <i class="bi bi-person-plus-fill me-1"></i> Buat Akun Buyer
          </button>
        </div>

        <div class="card-clean p-0 overflow-hidden bg-white">
          <div class="table-responsive-clean">
            <table class="table-clean">
              <thead>
                <tr>
                  <th>Nama</th>
                  <th>Email</th>
                  <th>Nomor WhatsApp</th>
                  <th>Status Akun</th>
                </tr>
              </thead>
              <tbody id="buyerTableBody">
                <tr><td colspan="4" class="text-center py-5 text-muted">Memuat akun Buyer...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
  </div>

  <div class="modal fade" id="modalBuyer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-navy">Buat Akun Buyer</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form id="formBuyer">
          <div class="modal-body">
            <div class="mb-3">
              <label for="buyerNama" class="form-label">Nama Buyer <span class="text-danger">*</span></label>
              <input id="buyerNama" name="nama" class="form-control" maxlength="255" required>
            </div>
            <div class="mb-3">
              <label for="buyerEmail" class="form-label">Email Buyer <span class="text-danger">*</span></label>
              <input id="buyerEmail" name="email" type="email" class="form-control" maxlength="255" required>
            </div>
            <div>
              <label for="buyerNoWa" class="form-label">Nomor WhatsApp <span class="text-secondary">(opsional)</span></label>
              <input id="buyerNoWa" name="no_wa" type="tel" class="form-control" maxlength="30">
            </div>
            <p class="small text-secondary mt-3 mb-0">Password tidak dibuat atau dikirim oleh Admin. Buyer akan menerima link untuk menetapkan password.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-kadin-primary btn-sm" id="btnSubmitBuyer">Buat Akun</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', async () => {
      if (!auth.guard(['admin'])) return;

      document.getElementById('sidebar-container').innerHTML = ui.renderDashboardSidebar('buyers');
      document.getElementById('topbar-container').innerHTML = ui.renderDashboardTopbar('Kelola Akun Buyer');

      const modal = new bootstrap.Modal(document.getElementById('modalBuyer'));
      const form = document.getElementById('formBuyer');
      const tableBody = document.getElementById('buyerTableBody');

      async function loadBuyers() {
        try {
          const response = await api.get('/admin/buyers');
          const buyers = response.data || [];
          if (!buyers.length) {
            tableBody.innerHTML = '<tr><td colspan="4" class="text-center py-5 text-muted">Belum ada akun Buyer.</td></tr>';
            return;
          }

          tableBody.innerHTML = buyers.map((buyer) => `
            <tr>
              <td class="fw-semibold">${ui.escapeHtml(buyer.nama)}</td>
              <td>${ui.escapeHtml(buyer.email)}</td>
              <td>${ui.escapeHtml(buyer.no_wa || '-')}</td>
              <td>${ui.renderBadge(buyer.status)}</td>
            </tr>
          `).join('');
        } catch (error) {
          ui.showAlert(error.message || 'Gagal memuat akun Buyer.', 'danger');
          tableBody.innerHTML = '<tr><td colspan="4" class="text-center py-5 text-muted">Data akun Buyer gagal dimuat.</td></tr>';
        }
      }

      document.getElementById('btnTambahBuyer').addEventListener('click', () => modal.show());

      form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const submitButton = document.getElementById('btnSubmitBuyer');
        submitButton.disabled = true;

        try {
          await api.post('/admin/buyers', {
            nama: document.getElementById('buyerNama').value.trim(),
            email: document.getElementById('buyerEmail').value.trim(),
            no_wa: document.getElementById('buyerNoWa').value.trim() || null,
          });
          form.reset();
          modal.hide();
          ui.showAlert('Akun Buyer dibuat. Link pengaturan password dikirim ke email Buyer.', 'success');
          await loadBuyers();
        } catch (error) {
          const validationMessage = error.errors
            ? Object.values(error.errors).flat().join(' ')
            : error.message;
          ui.showAlert(validationMessage || 'Gagal membuat akun Buyer.', 'danger');
        } finally {
          submitButton.disabled = false;
        }
      });

      await loadBuyers();
    });
  </script>
</body>
</html>
