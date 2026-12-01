/**
 * Skrip halaman: /index
 * (dipindah dari <script> inline di resources/views/index.blade.php)
 */

document.addEventListener('DOMContentLoaded', async () => {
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
            <div class="rounded bg-light p-2 text-navy fs-4 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; color: var(--kadin-navy);">
              <i class="bi bi-tag-fill text-warning"></i>
            </div>
            <div>
              <h6 class="fw-bold text-navy mb-0" style="font-size: 0.95rem;">${k.nama_kategori}</h6>
              <small class="text-secondary" style="font-size: 0.75rem;">${k.produk_count || 0} Produk</small>
            </div>
          </a>
        </div>
      `).join('');
    } else {
      katContainer.innerHTML = '<div class="col-12 text-center text-muted">Belum ada kategori.</div>';
    }

    // Render Produk Terbaru
    const prodContainer = document.getElementById('produkTerbaruList');
    if (katalogRes.data && katalogRes.data.length > 0) {
      prodContainer.innerHTML = katalogRes.data.map(p => `
        <div class="col-6 col-md-4 col-lg-3">
          <div class="card-clean card-interactive h-100 d-flex flex-column overflow-hidden">
            <div class="position-relative bg-light text-center" style="height: 180px; overflow: hidden;">
              ${p.foto_produk ?
                `<img src="${p.foto_url || p.foto_produk}" class="w-100 h-100 object-fit-cover" alt="${p.nama_produk}">` :
                `<div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image fs-1"></i></div>`
              }
              <span class="position-absolute top-0 start-0 m-2 badge bg-dark bg-opacity-75" style="font-size: 0.7rem;">
                ${p.kategori?.nama_kategori || 'Umum'}
              </span>
            </div>
            <div class="p-3 d-flex flex-column flex-grow-1">
              <div class="small text-secondary mb-1 d-flex align-items-center gap-1">
                <i class="bi bi-shop text-warning"></i> ${p.umkm?.nama_usaha || 'UMKM Binaan'}
              </div>
              <h6 class="fw-bold text-navy mb-2 text-truncate" title="${p.nama_produk}">
                <a href="/produk-detail?id=${p.id}" class="text-decoration-none text-navy">${p.nama_produk}</a>
              </h6>
              <div class="mt-auto pt-2 d-flex align-items-center justify-content-between border-top">
                <span class="fw-bold text-navy" style="font-size: 1rem;">${ui.formatRupiah(p.harga)}</span>
                <a href="/produk-detail?id=${p.id}" class="btn btn-sm btn-kadin-outline py-1 px-2" style="font-size: 0.8rem;">
                  Detail
                </a>
              </div>
            </div>
          </div>
        </div>
      `).join('');
    } else {
      prodContainer.innerHTML = '<div class="col-12 text-center text-muted py-4">Belum ada produk yang disetujui.</div>';
    }

    // Stats
    if (katalogRes.meta) {
      document.getElementById('statProdukCount').innerText = katalogRes.meta.total || katalogRes.data?.length || '0';
    }
    if (kategoriRes.total_umkm !== undefined) {
      document.getElementById('statUmkmCount').innerText = kategoriRes.total_umkm;
    } else {
      document.getElementById('statUmkmCount').innerText = '10+';
    }

  } catch (err) {
    console.error('Error loading landing data:', err);
  }
});
