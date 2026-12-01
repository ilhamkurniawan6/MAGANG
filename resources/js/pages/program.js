/**
 * Skrip halaman: /program
 * (dipindah dari <script> inline di resources/views/program.blade.php)
 */

document.addEventListener('DOMContentLoaded', async () => {
  const container = document.getElementById('programListContainer');

  try {
    const res = await api.get('/publik/program');
    const list = res.data || [];

    if (list.length === 0) {
      container.innerHTML = `
        <div class="col-12 text-center py-5">
          <div class="card-clean p-5">
            <i class="bi bi-calendar-x fs-1 text-muted d-block mb-3"></i>
            <h5 class="fw-bold text-navy">Belum ada program yang dibuka saat ini</h5>
            <p class="text-secondary small mb-0">Nantikan informasi pelatihan dan workshop KADIN periode berikutnya.</p>
          </div>
        </div>
      `;
      return;
    }

    container.innerHTML = list.map(p => `
      <div class="col-md-6 col-lg-4">
        <div class="card-clean card-interactive h-100 d-flex flex-column p-4">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-navy text-white text-capitalize px-2 py-1" style="background-color: var(--kadin-navy); font-size: 0.72rem;">
              <i class="bi bi-tag-fill text-warning me-1"></i> ${p.jenis}
            </span>
            <small class="text-muted"><i class="bi bi-people-fill text-primary"></i> ${p.peserta_count || 0} Terdaftar</small>
          </div>
          <h5 class="fw-bold text-navy mb-2" style="font-size: 1.05rem;">${p.judul}</h5>
          <div class="small text-secondary mb-3">
            <i class="bi bi-calendar3 text-warning me-1"></i> ${ui.formatDate(p.tanggal_mulai)} s.d ${ui.formatDate(p.tanggal_selesai)}
          </div>
          <p class="small text-secondary flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
            ${p.deskripsi}
          </p>
          <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
            <span class="small text-success fw-semibold"><i class="bi bi-check-circle-fill"></i> Pendaftaran Buka</span>
            <a href="${auth.isAuthenticated() ? '/program' : '/login'}" class="btn btn-sm btn-kadin-primary px-3">
              ${auth.isAuthenticated() ? 'Daftar Ikut' : 'Masuk & Daftar'}
            </a>
          </div>
        </div>
      </div>
    `).join('');

  } catch (err) {
    console.error('Error load public programs:', err);
    container.innerHTML = '<div class="col-12 text-center text-danger py-4">Gagal memuat daftar program.</div>';
  }
});
