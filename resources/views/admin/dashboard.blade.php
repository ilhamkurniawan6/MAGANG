<<<<<<< HEAD
@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'dashboard', 'title' => 'Dashboard Administrator'])

@section('title', 'Dashboard Administrator - KADIN Digital Hub')

@section('content')
=======
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Administrator - KADIN Digital Hub</title>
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

      <!-- Main Dashboard Content -->
      <main class="dashboard-content">
        <div id="alert-container"></div>
>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Ikhtisar Ekosistem KADIN</h1>
            <p class="text-secondary small mb-0">Pantau verifikasi UMKM, kurasi produk, Skor Lestari, dan program pembinaan.</p>
          </div>
          <div class="badge bg-white text-secondary border px-3 py-2 fw-medium shadow-xs" id="currentDate">-</div>
        </div>

        <!-- Metric Stat Cards -->
        <div class="row g-3 mb-4">
          <div class="col-sm-6 col-xl-3">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-secondary small fw-semibold">Menunggu Verifikasi</span>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-hourglass-split"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-2" id="statUmkmPending">-</h3>
<<<<<<< HEAD
              <a href="{{ route('admin.verifikasi-umkm') }}?status=pending" class="small text-navy text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
=======
              <a href="verifikasi-umkm.html?status=pending" class="small text-navy text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f
                Tinjau UMKM <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>

          <div class="col-sm-6 col-xl-3">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-secondary small fw-semibold">Menunggu Moderasi</span>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-box-seam"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-2" id="statProdukPending">-</h3>
<<<<<<< HEAD
              <a href="{{ route('admin.moderasi-produk') }}?status=menunggu_moderasi" class="small text-navy text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
=======
              <a href="moderasi-produk.html?status=menunggu_moderasi" class="small text-navy text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f
                Moderasi Produk <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>

          <div class="col-sm-6 col-xl-3">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-secondary small fw-semibold">UMKM Terverifikasi</span>
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-patch-check"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-2" id="statUmkmVerified">-</h3>
<<<<<<< HEAD
              <a href="{{ route('admin.skor-lestari') }}" class="small text-success text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
=======
              <a href="skor-lestari.html" class="small text-success text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f
                Cek Skor Lestari <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>

          <div class="col-sm-6 col-xl-3">
            <div class="stat-card h-100">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-secondary small fw-semibold">Program Pembinaan</span>
                <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-mortarboard"></i></div>
              </div>
              <h3 class="fw-bold text-navy mb-2" id="statProgramAktif">-</h3>
<<<<<<< HEAD
              <a href="{{ route('program') }}" class="small text-info text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
=======
              <a href="program.html" class="small text-info text-decoration-none fw-semibold d-inline-flex align-items-center gap-1">
>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f
                Kelola Program <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- Quick Access Tables -->
        <div class="row g-4">
          <!-- Antrean UMKM Baru -->
          <div class="col-lg-6">
            <div class="card-clean h-100 p-4">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-navy mb-0" style="font-size: 1rem;">
                  <i class="bi bi-building-exclamation text-warning me-1"></i> Pendaftaran UMKM Terbaru
                </h5>
<<<<<<< HEAD
                <a href="{{ route('admin.verifikasi-umkm') }}" class="btn btn-sm btn-kadin-outline py-1 px-2" style="font-size: 0.8rem;">Lihat Semua</a>
=======
                <a href="verifikasi-umkm.html" class="btn btn-sm btn-kadin-outline py-1 px-2" style="font-size: 0.8rem;">Lihat Semua</a>
>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f
              </div>
              <div class="table-responsive-clean">
                <table class="table-clean">
                  <thead>
                    <tr>
                      <th>Usaha</th>
                      <th>Kategori</th>
                      <th>Status</th>
                      <th class="text-end">Aksi</th>
                    </tr>
                  </thead>
                  <tbody id="tableUmkmRecent">
                    <tr><td colspan="4" class="text-center py-4"><div class="spinner-border spinner-border-sm text-navy"></div></td></tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Antrean Produk Baru -->
          <div class="col-lg-6">
            <div class="card-clean h-100 p-4">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-navy mb-0" style="font-size: 1rem;">
                  <i class="bi bi-box-arrow-in-up text-warning me-1"></i> Pengajuan Produk Baru
                </h5>
<<<<<<< HEAD
                <a href="{{ route('admin.moderasi-produk') }}" class="btn btn-sm btn-kadin-outline py-1 px-2" style="font-size: 0.8rem;">Lihat Semua</a>
=======
                <a href="moderasi-produk.html" class="btn btn-sm btn-kadin-outline py-1 px-2" style="font-size: 0.8rem;">Lihat Semua</a>
>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f
              </div>
              <div class="table-responsive-clean">
                <table class="table-clean">
                  <thead>
                    <tr>
                      <th>Produk</th>
                      <th>UMKM</th>
                      <th>Harga</th>
                      <th class="text-end">Status</th>
                    </tr>
                  </thead>
                  <tbody id="tableProdukRecent">
                    <tr><td colspan="4" class="text-center py-4"><div class="spinner-border spinner-border-sm text-navy"></div></td></tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
<<<<<<< HEAD
@endsection

@push('scripts')
  @vite('resources/js/pages/admin/dashboard.js')
@endpush
=======

      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', async () => {
      if (!auth.guard(['admin'])) return;

      document.getElementById('sidebar-container').innerHTML = ui.renderDashboardSidebar('dashboard');
      document.getElementById('topbar-container').innerHTML = ui.renderDashboardTopbar('Dashboard Administrator');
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
                <a href="verifikasi-umkm.html?id=${u.id}" class="btn btn-sm btn-kadin-primary py-1 px-2" style="font-size: 0.78rem;">Periksa</a>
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
  </script>
</body>
</html>
>>>>>>> 79e310bdcdcf9cebaf6d622e5125e607ecea415f
