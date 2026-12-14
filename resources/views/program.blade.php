<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Program & Pembinaan UMKM - KADIN Digital Hub</title>
  <meta name="description" content="Daftar pelatihan, seminar, dan pendampingan resmi dari KADIN Kota Yogyakarta untuk UMKM binaan.">
  @include('partials.favicon')
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  @vite(['resources/css/kadin.css', 'resources/js/app.js'])
</head>
<body>

  @include('partials.public-navbar', ['activeNav' => 'program'])

  <!-- Header -->
  <header class="py-5 bg-light border-bottom">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <span class="section-kicker d-block">Pengembangan Kapasitas Usaha</span>
          <h1 class="h3 fw-bold text-navy mb-2">Program Pelatihan & Pembinaan UMKM</h1>
          <p class="text-secondary mb-0">Inisiatif resmi KADIN Kota Yogyakarta untuk meningkatkan daya saing, standarisasi mutu, dan literasi ekspor mitra binaan.</p>
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
          <a href="/register-umkm" class="btn btn-kadin-primary btn-sm px-3">
            <i class="bi bi-building me-1" aria-hidden="true"></i> Gabung Jadi UMKM Binaan
          </a>
        </div>
      </div>
    </div>
  </header>

  <main class="py-5">
    <div class="container">
      <div class="row g-4" id="programListContainer">
        <div class="col-12 text-center py-5">
          <div class="spinner-border text-navy" role="status"><span class="visually-hidden">Memuat program pembinaan...</span></div>
        </div>
      </div>
    </div>
  </main>

  @include('partials.public-footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', async () => {
      const container = document.getElementById('programListContainer');

      try {
        const res = await api.get('/publik/program');
        const list = res.data || [];

        if (list.length === 0) {
          container.innerHTML = `
            <div class="col-12 text-center py-5">
              <div class="card-clean p-5">
                <i class="bi bi-calendar-x fs-1 text-secondary d-block mb-3" aria-hidden="true"></i>
                <h2 class="h5 fw-bold text-navy">Belum ada program yang dibuka saat ini</h2>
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
                  <i class="bi bi-tag-fill text-gold-bright me-1" aria-hidden="true"></i> ${ui.escapeHtml(p.jenis)}
                </span>
                <small class="text-secondary"><i class="bi bi-people-fill text-navy" aria-hidden="true"></i> ${p.peserta_count || 0} Terdaftar</small>
              </div>
              <h2 class="h5 fw-bold text-navy mb-2" style="font-size: 1.05rem;">${ui.escapeHtml(p.judul)}</h2>
              <div class="small text-secondary mb-3">
                <i class="bi bi-calendar3 text-gold-accessible me-1" aria-hidden="true"></i> ${ui.formatDate(p.tanggal_mulai)} s.d ${ui.formatDate(p.tanggal_selesai)}
              </div>
              <p class="small text-secondary flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                ${ui.escapeHtml(p.deskripsi)}
              </p>
              <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                <span class="small text-success-accessible fw-semibold"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Pendaftaran Buka</span>
                <a href="${auth.isAuthenticated() ? '/umkm/program' : '/login'}" class="btn btn-sm btn-kadin-primary px-3">
                  ${auth.isAuthenticated() ? 'Daftar Ikut' : 'Masuk & Daftar'}
                </a>
              </div>
            </div>
          </div>
        `).join('');

      } catch (err) {
        console.error('Error load public programs:', err);
        container.innerHTML = '<div class="col-12"><div class="alert alert-danger mb-0" role="alert">Gagal memuat daftar program. Silakan muat ulang halaman.</div></div>';
      }
    });
  </script>
</body>
</html>
