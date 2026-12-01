<<<<<<< HEAD
@extends('layouts.dashboard', ['role' => 'umkm', 'active' => 'peluang-bisnis', 'title' => 'Peluang Bisnis B2B (RFQ)'])

@section('title', 'Peluang Bisnis B2B (RFQ) - UMKM Hub KADIN')

@section('content')
=======
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peluang Bisnis B2B (RFQ) - UMKM Hub KADIN</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  @vite(['resources/css/kadin.css', 'resources/js/app.js'])
</head>
<body>

  <div class="dashboard-wrapper">
    <!-- Sidebar Container -->
    <div id="sidebar-container"></div>

    <div class="dashboard-main">
      <!-- Topbar Container -->
      <div id="topbar-container"></div>

      <!-- Main Content -->
      <main class="dashboard-content">
        <div id="alert-container"></div>
>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f

        <!-- Header Title -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Peluang Bisnis & Pengadaan B2B (RFQ)</h1>
            <p class="text-secondary small mb-0">Permintaan pengadaan resmi dari mitra korporat & buyer terverifikasi KADIN. Nyatakan kesanggupan usaha Anda!</p>
          </div>
          <div class="d-flex gap-2">
<<<<<<< HEAD
            <a href="{{ route('umkm.produk') }}" class="btn btn-kadin-outline btn-sm d-flex align-items-center gap-1">
              <i class="bi bi-boxes"></i> Kelola Produk
            </a>
            <a href="{{ route('umkm.skor-lestari') }}" class="btn btn-outline-success btn-sm d-flex align-items-center gap-1">
=======
            <a href="produk.html" class="btn btn-kadin-outline btn-sm d-flex align-items-center gap-1">
              <i class="bi bi-boxes"></i> Kelola Produk
            </a>
            <a href="skor-lestari.html" class="btn btn-outline-success btn-sm d-flex align-items-center gap-1">
>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f
              <i class="bi bi-shield-check"></i> Skor Lestari
            </a>
          </div>
        </div>

        <!-- Banner Info -->
        <div class="alert alert-info d-flex align-items-center gap-3 mb-4 shadow-xs" role="alert">
          <div class="rounded-circle bg-info bg-opacity-20 text-info p-2 d-flex">
            <i class="bi bi-briefcase-fill fs-4"></i>
          </div>
          <div>
            <strong>Akses Langsung ke Pengadaan Korporat</strong>
            <p class="mb-0 small text-secondary">Setiap respon minat Anda diteruskan langsung kepada pihak pengadaan/buyer. Pastikan profil dan produk usaha Anda sudah terverifikasi.</p>
          </div>
        </div>

        <!-- Stat Cards -->
        <div class="row g-3 mb-4">
          <div class="col-sm-6 col-xl-4">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold">Peluang Pengadaan Terbuka</span>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-megaphone-fill"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-1" id="statTotalPeluang">0</h3>
              <span class="small text-muted">Kebutuhan pengadaan aktif</span>
            </div>
          </div>

          <div class="col-sm-6 col-xl-4">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold">Minat Saya Terkirim</span>
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-check2-circle"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-1" id="statMinatSaya">0</h3>
              <span class="small text-muted">Pengadaan yang Anda tanggapi</span>
            </div>
          </div>

          <div class="col-sm-6 col-xl-4">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold">Sektor Pengadaan Aktif</span>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-tags-fill"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-1" id="statSektorAktif">0</h3>
              <span class="small text-muted">Kategori industri terlibat</span>
            </div>
          </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="card-clean p-3 mb-4 bg-white">
          <div class="row g-3 align-items-center">
            <div class="col-lg-5 col-md-6">
              <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari judul pengadaan atau nama buyer...">
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <select class="form-select" id="filterKategori">
                <option value="">Semua Sektor Kategori</option>
              </select>
            </div>
            <div class="col-lg-2 col-md-6">
              <select class="form-select" id="filterMinatStatus">
                <option value="all">Semua Peluang</option>
                <option value="belum">Belum Ditanggapi</option>
                <option value="sudah">Minat Terkirim</option>
              </select>
            </div>
            <div class="col-lg-2 col-md-6 text-end">
              <button class="btn btn-kadin-outline btn-sm w-100" id="btnResetFilter">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
              </button>
            </div>
          </div>
        </div>

        <!-- Peluang List Grid -->
        <div id="peluangListContainer" class="row g-4">
          <div class="col-12 text-center py-5 text-muted">
            <div class="spinner-border spinner-border-sm text-navy me-2"></div> Memuat peluang bisnis...
          </div>
        </div>
<<<<<<< HEAD
@endsection

@section('modals')
=======

      </main>
    </div>
  </div>

>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f
  <!-- Modal Ajukan Minat -->
  <div class="modal fade" id="modalMinat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold text-navy"><i class="bi bi-send-check text-warning me-2"></i>Nyatakan Minat Pengadaan (RFQ)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formMinat">
          <div class="modal-body p-4">
            <input type="hidden" id="minatPeluangId">
            <div class="mb-3 p-3 bg-light rounded-3 border">
              <label class="form-label text-secondary small fw-bold text-uppercase mb-1">Kebutuhan Pengadaan</label>
              <div class="fw-bold text-navy" id="minatJudulPeluang">-</div>
              <div class="small text-muted mt-1"><i class="bi bi-building me-1"></i>Buyer: <span id="minatBuyerNama" class="fw-semibold text-dark">-</span></div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold text-navy">Pesan Penawaran / Catatan Kesanggupan <span class="text-danger">*</span></label>
              <textarea class="form-control" id="minatCatatan" rows="4" placeholder="Jelaskan kesanggupan spesifikasi barang/jasa, kapasitas produksi, estimasi waktu penyelesaian, dan portofolio pendukung..." required></textarea>
              <small class="form-text text-muted">Pesan ini beserta profil dan kontak WhatsApp usaha Anda akan langsung diteruskan kepada pihak Buyer.</small>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-kadin-gold btn-sm" id="btnSubmitMinat">
              <i class="bi bi-send me-1"></i> Kirim Pernyataan Minat
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
<<<<<<< HEAD
@endsection

@push('scripts')
  @vite('resources/js/pages/umkm/peluang-bisnis.js')
@endpush
=======

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', async () => {
      if (!auth.guard(['umkm'])) return;

      document.getElementById('sidebar-container').innerHTML = ui.renderDashboardSidebar('peluang-bisnis');
      document.getElementById('topbar-container').innerHTML = ui.renderDashboardTopbar('Peluang Bisnis B2B (RFQ)');

      const user = auth.getUser();
      let allPeluang = [];
      const modalMinat = new bootstrap.Modal(document.getElementById('modalMinat'));

      // Load Categories
      try {
        const catRes = await api.get('/publik/kategori-produk');
        const categories = catRes.data || [];
        const katSelect = document.getElementById('filterKategori');
        katSelect.innerHTML = '<option value="">Semua Sektor Kategori</option>' + 
          categories.map(c => `<option value="${c.id}">${c.nama_kategori}</option>`).join('');
      } catch (err) {
        console.error('Error load categories:', err);
      }

      async function loadPeluang() {
        try {
          const res = await api.get('/umkm/peluang-bisnis');
          allPeluang = res.data || [];
          updateStats();
          renderPeluangList();
        } catch (err) {
          console.error('Error load peluang:', err);
          ui.showAlert(err.message || 'Gagal memuat peluang bisnis', 'danger');
        }
      }

      function updateStats() {
        const total = allPeluang.length;
        const minatCount = allPeluang.filter(p => p.is_interested).length;
        const sektorSet = new Set(allPeluang.map(p => p.kategori_produk_id).filter(Boolean));

        document.getElementById('statTotalPeluang').innerText = total;
        document.getElementById('statMinatSaya').innerText = minatCount;
        document.getElementById('statSektorAktif').innerText = sektorSet.size || (total > 0 ? 1 : 0);
      }

      function renderPeluangList() {
        const query = document.getElementById('searchInput').value.toLowerCase().trim();
        const katFilter = document.getElementById('filterKategori').value;
        const minatFilter = document.getElementById('filterMinatStatus').value;

        const filtered = allPeluang.filter(p => {
          const creatorName = (p.creator?.nama || p.creator?.name || '').toLowerCase();
          const matchQuery = !query || 
            p.judul.toLowerCase().includes(query) || 
            (p.deskripsi && p.deskripsi.toLowerCase().includes(query)) ||
            creatorName.includes(query);

          const matchKat = !katFilter || (p.kategori_produk_id && p.kategori_produk_id.toString() === katFilter);

          let matchMinat = true;
          if (minatFilter === 'belum') {
            matchMinat = !p.is_interested;
          } else if (minatFilter === 'sudah') {
            matchMinat = !!p.is_interested;
          }

          return matchQuery && matchKat && matchMinat;
        });

        const container = document.getElementById('peluangListContainer');
        if (!filtered.length) {
          container.innerHTML = `
            <div class="col-12 text-center py-5">
              <div class="rounded-circle bg-light d-inline-flex p-4 text-muted mb-3">
                <i class="bi bi-inbox fs-1"></i>
              </div>
              <h5 class="fw-bold text-navy mb-1">Tidak Ada Peluang Pengadaan yang Sesuai</h5>
              <p class="text-secondary small">Coba ubah kata kunci pencarian atau reset filter untuk melihat peluang lainnya.</p>
            </div>
          `;
          return;
        }

        container.innerHTML = filtered.map(p => {
          const isMinat = p.is_interested;
          const creator = p.creator || {};
          const creatorDisplayName = creator.nama || creator.name || 'Mitra Buyer KADIN';
          const kategoriNama = p.kategori?.nama_kategori || 'Semua Sektor';
          const peminatCount = p.peminat_count || 0;

          return `
            <div class="col-md-6 col-lg-4">
              <div class="card h-100 border rounded-3 shadow-xs bg-white d-flex flex-column hover-shadow transition">
                <div class="p-4 d-flex flex-column flex-grow-1">
                  
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-2 py-1">
                      <i class="bi bi-tag-fill me-1"></i>${kategoriNama}
                    </span>
                    <span class="badge bg-light text-secondary border px-2 py-1 small">
                      <i class="bi bi-people-fill text-warning me-1"></i> ${peminatCount} UMKM Tertarik
                    </span>
                  </div>

                  <h5 class="fw-bold text-navy mb-2" style="font-size: 1.05rem; line-height: 1.4;">${p.judul}</h5>
                  
                  <div class="small text-muted mb-3 d-flex align-items-center gap-1">
                    <i class="bi bi-building text-warning"></i>
                    <span class="fw-semibold text-dark">${creatorDisplayName}</span>
                  </div>

                  <p class="text-secondary small mb-3 flex-grow-1" style="line-height: 1.5;">
                    ${p.deskripsi ? (p.deskripsi.length > 150 ? p.deskripsi.substring(0, 150) + '...' : p.deskripsi) : '-'}
                  </p>

                  <div class="p-3 bg-light rounded-3 border mb-3 small">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <span class="text-muted"><i class="bi bi-box-seam me-1"></i>Volume Target:</span>
                      <span class="fw-bold text-navy">${p.target_volume || 'Sesuai kesepakatan'}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                      <span class="text-muted"><i class="bi bi-clock-history me-1"></i>Kapasitas/Waktu:</span>
                      <span class="fw-bold text-primary">${p.kapasitas || 'Fleksibel'}</span>
                    </div>
                  </div>

                  <div class="mt-auto">
                    ${isMinat ? `
                      <button class="btn btn-success btn-sm w-100 d-flex align-items-center justify-content-center gap-1 disabled" disabled>
                        <i class="bi bi-check-circle-fill"></i> Minat Sudah Dikirim
                      </button>
                    ` : `
                      <button class="btn btn-kadin-gold btn-sm w-100 d-flex align-items-center justify-content-center gap-1 btn-ajukan-minat" 
                              data-id="${p.id}" 
                              data-judul="${p.judul.replace(/"/g, '&quot;')}" 
                              data-buyer="${creatorDisplayName.replace(/"/g, '&quot;')}">
                        <i class="bi bi-send-check"></i> Nyatakan Minat
                      </button>
                    `}
                  </div>

                </div>
              </div>
            </div>
          `;
        }).join('');

        // Bind button ajukan minat
        document.querySelectorAll('.btn-ajukan-minat').forEach(btn => {
          btn.addEventListener('click', () => {
            document.getElementById('minatPeluangId').value = btn.getAttribute('data-id');
            document.getElementById('minatJudulPeluang').innerText = btn.getAttribute('data-judul');
            document.getElementById('minatBuyerNama').innerText = btn.getAttribute('data-buyer');
            document.getElementById('minatCatatan').value = '';
            modalMinat.show();
          });
        });
      }

      // Filter listeners
      document.getElementById('searchInput').addEventListener('input', renderPeluangList);
      document.getElementById('filterKategori').addEventListener('change', renderPeluangList);
      document.getElementById('filterMinatStatus').addEventListener('change', renderPeluangList);
      
      document.getElementById('btnResetFilter').addEventListener('click', () => {
        document.getElementById('searchInput').value = '';
        document.getElementById('filterKategori').value = '';
        document.getElementById('filterMinatStatus').value = 'all';
        renderPeluangList();
      });

      // Submit Form Minat
      document.getElementById('formMinat').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('minatPeluangId').value;
        const catatan = document.getElementById('minatCatatan').value.trim();
        const submitBtn = document.getElementById('btnSubmitMinat');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengirim...';

        try {
          await api.post(`/umkm/peluang-bisnis/${id}/minat`, { catatan });
          modalMinat.hide();
          ui.showAlert('Pernyataan minat Anda berhasil dikirimkan kepada Buyer!', 'success');
          await loadPeluang();
        } catch (err) {
          ui.showAlert(err.message || 'Gagal mengirim minat', 'danger');
        } finally {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="bi bi-send me-1"></i> Kirim Pernyataan Minat';
        }
      });

      await loadPeluang();
    });
  </script>
</body>
</html>
>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f
