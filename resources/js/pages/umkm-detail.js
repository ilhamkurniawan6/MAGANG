/**
 * Skrip halaman: /umkm-detail
 * (dipindah dari <script> inline di resources/views/umkm-detail.blade.php)
 */

document.addEventListener('DOMContentLoaded', async () => {
  const urlParams = new URLSearchParams(window.location.search);
  const umkmId = urlParams.get('id');

  if (!umkmId) {
    ui.toast('ID UMKM tidak valid.', 'warning');
    setTimeout(() => { window.location.href = '/katalog'; }, 1500);
    return;
  }

  try {
    const res = await api.get(`/publik/umkm/${umkmId}`);
    const u = res.data;

    if (!u) {
      ui.toast('UMKM tidak ditemukan atau belum terverifikasi', 'warning');
      setTimeout(() => { window.location.href = '/katalog'; }, 1500);
      return;
    }

    document.getElementById('umkmNamaUsaha').innerText = u.nama_usaha;
    document.getElementById('umkmKategoriDeskripsi').innerText = `Sektor: ${u.kategori?.nama_kategori || 'Umum'}`;
    document.getElementById('umkmAlamat').innerText = u.alamat || '-';
    document.getElementById('umkmKontak').innerText = u.kontak_wa || '-';
    document.getElementById('umkmEmail').innerText = u.email_usaha || u.user?.email || '-';
    document.getElementById('umkmDeskripsi').innerText = u.deskripsi || 'Belum ada deskripsi profil usaha.';
    document.getElementById('umkmLogo').innerText = (u.nama_usaha || 'U').charAt(0).toUpperCase();

    // Skor KADIN Lestari
    if (u.skor_lestari_level) {
      document.getElementById('badgeSkorLestari').innerHTML = ui.renderLestariBadge(u.skor_lestari_level, u.skor_lestari);
      document.getElementById('skorAngkaBadge').innerHTML = ui.renderLestariBadge(u.skor_lestari_level, u.skor_lestari);
      document.getElementById('skorLestariDetailBox').innerHTML = `
        <div class="p-2 bg-light rounded border small mb-2">
          <div class="d-flex justify-content-between mb-1">
            <span class="text-secondary">Level Keberlanjutan:</span>
            <span class="fw-bold text-capitalize text-navy">${u.skor_lestari_level}</span>
          </div>
          <div class="d-flex justify-content-between">
            <span class="text-secondary">Skor Indeks:</span>
            <span class="fw-bold text-navy">${u.skor_lestari || 0} / 100</span>
          </div>
        </div>
      `;
    } else {
      document.getElementById('badgeSkorLestari').innerHTML = ui.renderLestariBadge('bronze', 0);
      document.getElementById('skorAngkaBadge').innerText = '0/100';
    }

    // Tags Ramah Lingkungan
    const tagsContainer = document.getElementById('tagsRamahLingkungan');
    const tags = Array.isArray(u.praktik_ramah_lingkungan) ? u.praktik_ramah_lingkungan : [];
    if (tags.length > 0) {
      tagsContainer.innerHTML = tags.map(t => ui.renderTagPraktik(t)).join('');
    } else {
      tagsContainer.innerHTML = '';
    }

    // WA Direct
    let phone = u.kontak_wa ? u.kontak_wa.replace(/[^0-9]/g, '') : '';
    if (phone.startsWith('0')) phone = '62' + phone.substring(1);
    const msg = encodeURIComponent(`Halo ${u.nama_usaha}, saya melihat profil usaha Anda di KADIN Digital Hub Yogyakarta.`);
    document.getElementById('waDirectBtn').href = `https://wa.me/${phone}?text=${msg}`;

    // Render Produk
    const grid = document.getElementById('produkUmkmGrid');
    const produkList = u.produk || [];
    document.getElementById('produkCount').innerText = produkList.length;

    if (produkList.length === 0) {
      grid.innerHTML = '<div class="col-12 text-center text-muted py-5 card-clean">Belum ada produk yang disetujui untuk UMKM ini.</div>';
      return;
    }

    grid.innerHTML = produkList.map(p => `
      <div class="col-md-6">
        <div class="card-clean card-interactive h-100 d-flex flex-column overflow-hidden">
          <div class="position-relative bg-light text-center" style="height: 180px; overflow: hidden;">
            ${p.foto_produk ?
              `<img src="${p.foto_url || p.foto_produk}" class="w-100 h-100 object-fit-cover" alt="${p.nama_produk}">` :
              `<div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image fs-1"></i></div>`
            }
          </div>
          <div class="p-3 d-flex flex-column flex-grow-1">
            <h6 class="fw-bold text-navy mb-1 text-truncate">${p.nama_produk}</h6>
            <div class="fw-bold text-warning mb-2">${ui.formatRupiah(p.harga)}</div>
            <div class="mt-auto pt-2 border-top d-flex justify-content-end">
              <a href="/produk-detail?id=${p.id}" class="btn btn-sm btn-kadin-outline px-3">
                Detail Produk
              </a>
            </div>
          </div>
        </div>
      </div>
    `).join('');

  } catch (err) {
    console.error('Error load profil UMKM:', err);
    ui.toast('Gagal memuat profil UMKM.', 'danger');
  }
});
