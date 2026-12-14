<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KADIN Digital Hub - Berdayakan UMKM Binaan Kota Yogyakarta</title>
  <meta name="description" content="Platform resmi KADIN Kota Yogyakarta untuk kurasi, pembinaan, dan etalase digital produk unggulan UMKM binaan.">
  @include('partials.favicon')
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  @vite(['resources/css/kadin.css', 'resources/js/app.js'])
</head>
<body>

  @include('partials.public-navbar', ['activeNav' => 'beranda'])

  <main>
  <!-- Hero Section -->
  <section class="hero-slideshow py-5">
    <div class="hero-slides" id="heroSlides" aria-hidden="true">
      <img src="/images/kegiatan/kegiatan-2.jpg" alt="Kegiatan Rapat dan Pembinaan KADIN Kota Yogyakarta" width="1600" height="900" fetchpriority="high" decoding="async" class="hero-slide active">
      <img src="/images/kegiatan/kegiatan-3.jpg" alt="Dokumentasi Tim dan Kegiatan KADIN Kota Yogyakarta" width="1600" height="900" decoding="async" class="hero-slide">
      <img src="/images/kegiatan/kegiatan-1.jpg" alt="Pelatihan dan Sosialisasi UMKM KADIN Kota Yogyakarta" width="1600" height="900" decoding="async" class="hero-slide low-res">
    </div>
    <div class="hero-overlay" aria-hidden="true"></div>
    <div class="container py-4 hero-content">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <p class="text-gold-bright fw-semibold small mb-2">Platform Resmi KADIN Kota Yogyakarta</p>
          <h1 class="display-5 fw-bold text-white mb-3">
            Pusat Kurasi & Etalase Digital Produk Unggulan UMKM Binaan
          </h1>
          <p class="lead text-light text-opacity-75 mb-4" style="font-size: 1.05rem;">
            Menghubungkan pelaku usaha mikro, kecil, dan menengah dengan pasar yang lebih luas melalui proses verifikasi resmi dan jaminan mutu dari KADIN.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="/katalog" class="btn btn-kadin-gold px-4 py-2">
              <i class="bi bi-grid me-2" aria-hidden="true"></i> Jelajahi Katalog Produk
            </a>
            <a href="/register-umkm" class="btn btn-outline-light px-4 py-2">
              <i class="bi bi-building me-2" aria-hidden="true"></i> Daftarkan Usaha Anda
            </a>
          </div>
          <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
            <div class="hero-indicators mt-0" id="heroIndicators" role="tablist" aria-label="Slide foto kegiatan KADIN">
              <button type="button" class="hero-indicator-btn active" data-slide="0" aria-label="Foto kegiatan 1"></button>
              <button type="button" class="hero-indicator-btn" data-slide="1" aria-label="Foto kegiatan 2"></button>
              <button type="button" class="hero-indicator-btn" data-slide="2" aria-label="Foto kegiatan 3"></button>
            </div>
            <button type="button" id="heroPauseBtn" class="btn btn-sm btn-outline-light hero-pause-btn" aria-pressed="false" aria-label="Jeda pergantian slide foto kegiatan">
              <i class="bi bi-pause-fill" aria-hidden="true"></i> <span class="pause-label">Jeda</span>
            </button>
            <span class="small text-light text-opacity-75" id="heroSlideCaption"></span>
          </div>
        </div>
        <div class="col-lg-5 text-center">
          <div class="p-4 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-20 backdrop-blur hero-stats-panel">
            <div class="row g-3">
              <div class="col-6">
                <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10 text-center">
                  <div class="h3 fw-bold text-gold-bright mb-1" id="statUmkmCount">-</div>
                  <small class="text-light text-opacity-75">UMKM Terverifikasi</small>
                </div>
              </div>
              <div class="col-6">
                <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10 text-center">
                  <div class="h3 fw-bold text-gold-bright mb-1" id="statProdukCount">-</div>
                  <small class="text-light text-opacity-75">Produk Terkurasi</small>
                </div>
              </div>
              <div class="col-12 mt-3">
                <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10 text-start">
                  <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-shield-check text-gold-bright fs-4" aria-hidden="true"></i>
                    <h2 class="h6 text-white mb-0 fw-bold">Standar Kurasi Resmi</h2>
                  </div>
                  <p class="small text-light text-opacity-75 mb-0">
                    Setiap produk yang tayang telah diverifikasi legalitas dan kualitasnya oleh tim kurator KADIN.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Kategori Unggulan Section -->
  <section class="py-5 bg-light border-bottom">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
          <span class="section-kicker d-block">Kategori Pilihan</span>
          <h2 class="h3 fw-bold text-navy mb-0">Sektor Industri Binaan</h2>
        </div>
        <a href="/katalog" class="btn btn-sm btn-kadin-outline">Lihat Semua Kategori <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
      </div>
      <div class="row g-3" id="kategoriList">
        <div class="col-12 text-center py-4">
          <div class="spinner-border text-navy" role="status"><span class="visually-hidden">Memuat kategori...</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Produk Unggulan Section -->
  <section class="py-5">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
          <span class="section-kicker d-block">Katalog Terbaru</span>
          <h2 class="h3 fw-bold text-navy mb-0">Produk Terkurasi Siap Transaksi</h2>
        </div>
        <a href="/katalog" class="btn btn-sm btn-kadin-outline">Lihat Semua Produk <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
      </div>

      <div class="row g-4" id="produkTerbaruList">
        <div class="col-12 text-center py-5">
          <div class="spinner-border text-navy" role="status"><span class="visually-hidden">Memuat produk terbaru...</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Tentang & Alur Onboarding Section -->
  <section class="py-5 bg-light border-top border-bottom" id="tentang">
    <div class="container">
      <div class="text-center mx-auto mb-5" style="max-width: 680px;">
        <span class="section-kicker d-block">Alur KADIN Hub</span>
        <h2 class="h3 fw-bold text-navy">Bagaimana UMKM Bergabung?</h2>
        <p class="text-secondary">Proses terstruktur untuk memastikan mutu dan kredibilitas setiap mitra binaan KADIN.</p>
      </div>

      <div class="row g-4">
        <div class="col-md-3">
          <div class="card-clean p-4 h-100 text-center">
            <div class="rounded-circle bg-navy text-white d-inline-flex align-items-center justify-content-center mb-3 fw-bold fs-5" style="width: 48px; height: 48px; background-color: var(--kadin-navy);">1</div>
            <h3 class="h5 fw-bold mb-2">Registrasi Mandiri</h3>
            <p class="small text-secondary mb-0">UMKM mendaftar akun dan memasukkan informasi legalitas dasar usaha.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-clean p-4 h-100 text-center">
            <div class="rounded-circle bg-navy text-white d-inline-flex align-items-center justify-content-center mb-3 fw-bold fs-5" style="width: 48px; height: 48px; background-color: var(--kadin-navy);">2</div>
            <h3 class="h5 fw-bold mb-2">Verifikasi KADIN</h3>
            <p class="small text-secondary mb-0">Tim Administrator KADIN memverifikasi keabsahan data profil UMKM.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-clean p-4 h-100 text-center">
            <div class="rounded-circle bg-navy text-white d-inline-flex align-items-center justify-content-center mb-3 fw-bold fs-5" style="width: 48px; height: 48px; background-color: var(--kadin-navy);">3</div>
            <h3 class="h5 fw-bold mb-2">Upload & Moderasi</h3>
            <p class="small text-secondary mb-0">UMKM mengunggah katalog produk yang kemudian dikurasi oleh admin.</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card-clean p-4 h-100 text-center">
            <div class="rounded-circle bg-gold text-navy d-inline-flex align-items-center justify-content-center mb-3 fw-bold fs-5" style="width: 48px; height: 48px;">4</div>
            <h3 class="h5 fw-bold mb-2">Etalase Publik</h3>
            <p class="small text-secondary mb-0">Produk yang disetujui tayang resmi di etalase dan dapat dihubungi langsung via WhatsApp.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  </main>

  @include('partials.public-footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', async () => {
      let heroSlideTimer = null;
      let heroPaused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const pauseBtn = document.getElementById('heroPauseBtn');

      const syncPauseButton = () => {
        if (!pauseBtn) return;
        pauseBtn.setAttribute('aria-pressed', heroPaused ? 'true' : 'false');
        pauseBtn.setAttribute('aria-label', heroPaused ? 'Putar pergantian slide foto kegiatan' : 'Jeda pergantian slide foto kegiatan');
        pauseBtn.innerHTML = heroPaused
          ? '<i class="bi bi-play-fill" aria-hidden="true"></i> <span class="pause-label">Putar</span>'
          : '<i class="bi bi-pause-fill" aria-hidden="true"></i> <span class="pause-label">Jeda</span>';
      };
      syncPauseButton();

      function initHeroSlideshow() {
        if (heroSlideTimer) {
          clearInterval(heroSlideTimer);
          heroSlideTimer = null;
        }
        const slides = document.querySelectorAll('.hero-slide');
        const indicators = document.querySelectorAll('.hero-indicator-btn');
        const captionEl = document.getElementById('heroSlideCaption');
        if (slides.length === 0) return;

        let currentSlide = 0;
        const updateCaption = (idx) => {
          if (captionEl) {
            captionEl.textContent = slides[idx]?.dataset?.caption || '';
          }
        };
        updateCaption(0);

        if (slides.length > 1) {
          const setSlide = (idx) => {
            slides[currentSlide].classList.remove('active');
            indicators[currentSlide]?.classList.remove('active');
            currentSlide = idx;
            slides[currentSlide].classList.add('active');
            indicators[currentSlide]?.classList.add('active');
            updateCaption(currentSlide);
          };

          const startTimer = () => {
            if (heroSlideTimer) clearInterval(heroSlideTimer);
            if (!heroPaused) {
              heroSlideTimer = setInterval(() => setSlide((currentSlide + 1) % slides.length), 5000);
            }
          };

          startTimer();

          indicators.forEach((btn, idx) => {
            btn.addEventListener('click', () => {
              setSlide(idx);
              startTimer();
            });
          });

          if (pauseBtn) {
            pauseBtn.onclick = () => {
              heroPaused = !heroPaused;
              syncPauseButton();
              if (heroPaused && heroSlideTimer) {
                clearInterval(heroSlideTimer);
                heroSlideTimer = null;
              } else {
                startTimer();
              }
            };
          }
        }
      }

      // Jalankan slideshow awal sambil memuat foto dinamis dari API
      initHeroSlideshow();

      try {
        const fotoRes = await api.get('/publik/foto-kegiatan');
        const fotoItems = fotoRes.data || [];
        if (fotoItems.length > 0) {
          const slidesBox = document.getElementById('heroSlides');
          const indicatorsBox = document.getElementById('heroIndicators');
          slidesBox.innerHTML = fotoItems.map((item, idx) => `
            <img src="${ui.escapeHtml(item.foto_url)}"
                 alt="${ui.escapeHtml(item.judul)}"
                 width="1600"
                 height="900"
                 ${idx === 0 ? 'fetchpriority="high"' : 'loading="lazy"'}
                 decoding="async"
                 data-caption="${ui.escapeHtml(item.judul)}"
                 class="hero-slide ${idx === 0 ? 'active' : ''}"
                 onerror="this.onerror=null; this.src='/images/kegiatan/kegiatan-2.jpg';">
          `).join('');
          indicatorsBox.innerHTML = fotoItems.length > 1
            ? fotoItems.map((item, idx) => `
                <button type="button" class="hero-indicator-btn ${idx === 0 ? 'active' : ''}" data-slide="${idx}" aria-label="${ui.escapeHtml(item.judul)}"></button>
              `).join('')
            : '';
          initHeroSlideshow();
        }
      } catch (e) {
        console.warn('Menggunakan foto kegiatan bawaan:', e);
      }

      // Load Kategori & Produk
      try {
        const [kategoriRes, katalogRes] = await Promise.all([
          api.get('/publik/kategori-produk'),
          api.get('/publik/katalog?limit=8')
        ]);

        // Render Kategori
        const katContainer = document.getElementById('kategoriList');
        if (kategoriRes.data && kategoriRes.data.length > 0) {
          katContainer.innerHTML = kategoriRes.data.map(k => `
            <div class="col-6 col-md-4 col-lg-3">
              <a href="/katalog?kategori_id=${k.id}" class="card-clean card-interactive p-3 d-flex align-items-center gap-3 text-decoration-none h-100">
                <div class="rounded bg-light p-2 text-navy fs-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; color: var(--kadin-navy);">
                  <i class="bi bi-tag-fill text-gold-accessible" aria-hidden="true"></i>
                </div>
                <div class="min-w-0">
                  <h3 class="h6 fw-bold text-navy mb-0 text-truncate" style="font-size: 0.95rem;">${ui.escapeHtml(k.nama_kategori)}</h3>
                  <small class="text-secondary" style="font-size: 0.78rem;">${k.produk_count || 0} Produk</small>
                </div>
              </a>
            </div>
          `).join('');
        } else {
          katContainer.innerHTML = '<div class="col-12 text-center text-secondary py-4">Belum ada kategori tersedia.</div>';
        }

        // Render Produk Terbaru
        const prodContainer = document.getElementById('produkTerbaruList');
        if (katalogRes.data && katalogRes.data.length > 0) {
          prodContainer.innerHTML = katalogRes.data.map(p => {
            const imgSrc = p.foto_produk ? (p.foto_url || p.foto_produk) : null;
            return `
            <div class="col-6 col-md-4 col-lg-3">
              <div class="card-clean card-interactive h-100 d-flex flex-column overflow-hidden">
                <div class="position-relative bg-light text-center" style="height: 180px; overflow: hidden;">
                  ${ui.renderProductImage(imgSrc, p.nama_produk, { width: 400, height: 180 })}
                  <span class="position-absolute top-0 start-0 m-2 badge bg-dark bg-opacity-75" style="font-size: 0.7rem;">
                    ${ui.escapeHtml(p.kategori?.nama_kategori || 'Umum')}
                  </span>
                </div>
                <div class="p-3 d-flex flex-column flex-grow-1">
                  <div class="small text-secondary mb-1 d-flex align-items-center gap-1">
                    <i class="bi bi-shop text-gold-accessible" aria-hidden="true"></i>
                    <span class="text-truncate">${ui.escapeHtml(p.umkm?.nama_usaha || 'UMKM Binaan')}</span>
                  </div>
                  <h3 class="h6 fw-bold text-navy mb-2 text-truncate" title="${ui.escapeHtml(p.nama_produk)}">
                    <a href="/produk-detail?id=${p.id}" class="text-decoration-none text-navy">${ui.escapeHtml(p.nama_produk)}</a>
                  </h3>
                  <div class="mt-auto pt-2 d-flex align-items-center justify-content-between gap-2 border-top">
                    <span class="fw-bold text-navy" style="font-size: 0.98rem;">${ui.formatRupiah(p.harga)}</span>
                    <a href="/produk-detail?id=${p.id}" class="btn btn-sm btn-kadin-outline py-1 px-2">
                      Detail
                    </a>
                  </div>
                </div>
              </div>
            </div>
          `;
          }).join('');
        } else {
          prodContainer.innerHTML = '<div class="col-12 text-center text-secondary py-4">Belum ada produk yang disetujui.</div>';
        }

        // Stats (hanya tampilkan angka nyata dari API)
        if (katalogRes.meta && katalogRes.meta.total !== undefined) {
          document.getElementById('statProdukCount').innerText = katalogRes.meta.total;
        } else if (Array.isArray(katalogRes.data)) {
          document.getElementById('statProdukCount').innerText = katalogRes.data.length;
        }
        if (kategoriRes.total_umkm !== undefined && kategoriRes.total_umkm !== null) {
          document.getElementById('statUmkmCount').innerText = kategoriRes.total_umkm;
        } else {
          document.getElementById('statUmkmCount').innerText = '-';
        }

      } catch (err) {
        console.error('Error loading landing data:', err);
        document.getElementById('kategoriList').innerHTML = `
          <div class="col-12">
            <div class="alert alert-danger mb-0" role="alert">
              Gagal memuat daftar kategori industri. Pastikan server backend aktif lalu muat ulang halaman.
            </div>
          </div>`;
        document.getElementById('produkTerbaruList').innerHTML = `
          <div class="col-12">
            <div class="alert alert-danger mb-0" role="alert">
              Gagal memuat produk terkurasi terbaru. Silakan coba muat ulang halaman.
            </div>
          </div>`;
      }
    });
  </script>
</body>
</html>
