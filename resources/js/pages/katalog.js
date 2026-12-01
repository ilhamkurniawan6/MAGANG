/**
 * Skrip halaman: /katalog
 * (dipindah dari <script> inline di resources/views/katalog.blade.php)
 */

let currentPage = 1;

document.addEventListener('DOMContentLoaded', async () => {
  // Pre-fill dari URL params
  const urlParams = new URLSearchParams(window.location.search);
  const initialKategori = urlParams.get('kategori_id') || '';
  const initialSearch = urlParams.get('q') || '';

  // Load Kategori
  try {
    const katRes = await api.get('/publik/kategori-produk');
    const katSelect = document.getElementById('kategoriSelect');
    if (katRes.data) {
      katRes.data.forEach(k => {
        const opt = document.createElement('option');
        opt.value = k.id;
        opt.textContent = k.nama_kategori;
        if (String(k.id) === String(initialKategori)) opt.selected = true;
        katSelect.appendChild(opt);
      });
    }
  } catch (err) {
    console.error('Gagal load kategori:', err);
  }

  if (initialSearch) {
    document.getElementById('searchInput').value = initialSearch;
  }

  loadKatalog(1);

  document.getElementById('filterForm').addEventListener('submit', (e) => {
    e.preventDefault();
    loadKatalog(1);
  });

  document.getElementById('resetBtn').addEventListener('click', () => {
    document.getElementById('searchInput').value = '';
    document.getElementById('kategoriSelect').value = '';
    document.getElementById('sortSelect').value = 'terbaru';
    loadKatalog(1);
  });
});

async function loadKatalog(page = 1) {
  currentPage = page;
  const q = document.getElementById('searchInput').value;
  const kategori_id = document.getElementById('kategoriSelect').value;
  const sort = document.getElementById('sortSelect').value;

  const grid = document.getElementById('produkGrid');
  grid.innerHTML = '<div class="col-12 text-center py-5"><div class="spinner-border text-navy" role="status"></div></div>';

  try {
    const params = new URLSearchParams({
      page,
      limit: 12,
      ...(q ? { q } : {}),
      ...(kategori_id ? { kategori_id } : {}),
      ...(sort ? { sort } : {})
    });

    const res = await api.get(`/publik/katalog?${params.toString()}`);

    const total = res.meta?.total !== undefined ? res.meta.total : (res.data ? res.data.length : 0);
    document.getElementById('totalCountBadge').innerHTML = `Menampilkan <strong>${total}</strong> produk disetujui`;

    if (!res.data || res.data.length === 0) {
      grid.innerHTML = `
        <div class="col-12 text-center py-5">
          <div class="p-5 card-clean">
            <i class="bi bi-box-seam fs-1 text-muted mb-3 d-block"></i>
            <h5 class="fw-bold text-navy">Tidak ada produk ditemukan</h5>
            <p class="text-secondary small mb-0">Coba ubah kata kunci atau filter kategori Anda.</p>
          </div>
        </div>
      `;
      document.getElementById('paginationContainer').innerHTML = '';
      return;
    }

    grid.innerHTML = res.data.map(p => `
      <div class="col-md-6 col-xl-4">
        <div class="card-clean card-interactive h-100 d-flex flex-column overflow-hidden">
          <div class="position-relative bg-light text-center" style="height: 190px; overflow: hidden;">
            ${p.foto_produk ?
              `<img src="${p.foto_url || p.foto_produk}" class="w-100 h-100 object-fit-cover" alt="${p.nama_produk}">` :
              `<div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image fs-1"></i></div>`
            }
            <span class="position-absolute top-0 start-0 m-2 badge bg-dark bg-opacity-75" style="font-size: 0.72rem;">
              ${p.kategori?.nama_kategori || 'Umum'}
            </span>
          </div>
          <div class="p-3 d-flex flex-column flex-grow-1">
            <div class="small text-secondary mb-1 d-flex align-items-center gap-1">
              <i class="bi bi-shop text-warning"></i>
              <a href="/umkm-detail?id=${p.umkm?.id}" class="text-secondary text-decoration-none hover-gold">
                ${p.umkm?.nama_usaha || 'UMKM Binaan'}
              </a>
            </div>
            <h5 class="fw-bold text-navy mb-2 text-truncate" title="${p.nama_produk}">
              <a href="/produk-detail?id=${p.id}" class="text-decoration-none text-navy">${p.nama_produk}</a>
            </h5>
            <p class="small text-secondary mb-3 text-truncate-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 38px;">
              ${p.deskripsi || 'Tidak ada deskripsi'}
            </p>
            <div class="mt-auto pt-2 d-flex align-items-center justify-content-between border-top">
              <div>
                <span class="d-block text-secondary" style="font-size: 0.75rem;">Harga</span>
                <span class="fw-bold text-navy" style="font-size: 1.05rem;">${ui.formatRupiah(p.harga)}</span>
              </div>
              <a href="/produk-detail?id=${p.id}" class="btn btn-sm btn-kadin-primary px-3">
                Detail <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    `).join('');

    // Render Pagination
    renderPagination(res.meta);

  } catch (err) {
    console.error('Error load katalog:', err);
    grid.innerHTML = '<div class="col-12 text-center text-danger py-4">Gagal memuat katalog. Pastikan backend server aktif.</div>';
  }
}

function renderPagination(meta) {
  const container = document.getElementById('paginationContainer');
  if (!meta || meta.last_page <= 1) {
    container.innerHTML = '';
    return;
  }

  let html = '<ul class="pagination">';
  // Prev
  html += `<li class="page-item ${meta.current_page === 1 ? 'disabled' : ''}">
    <button class="page-link" onclick="loadKatalog(${meta.current_page - 1})">Sebelumnya</button>
  </li>`;

  for (let i = 1; i <= meta.last_page; i++) {
    html += `<li class="page-item ${meta.current_page === i ? 'active' : ''}">
      <button class="page-link" onclick="loadKatalog(${i})">${i}</button>
    </li>`;
  }

  // Next
  html += `<li class="page-item ${meta.current_page === meta.last_page ? 'disabled' : ''}">
    <button class="page-link" onclick="loadKatalog(${meta.current_page + 1})">Berikutnya</button>
  </li>`;
  html += '</ul>';

  container.innerHTML = html;
}

// Fungsi yang dipanggil dari atribut onclick/onchange di HTML harus global.
Object.assign(window, { loadKatalog });
