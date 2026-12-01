/**
 * Skrip halaman: /produk-detail
 * (dipindah dari <script> inline di resources/views/produk-detail.blade.php)
 */

document.addEventListener('DOMContentLoaded', async () => {
  const urlParams = new URLSearchParams(window.location.search);
  const produkId = urlParams.get('id');

  if (!produkId) {
    ui.toast('Produk tidak ditemukan', 'warning');
    setTimeout(() => { window.location.href = '/katalog'; }, 1500);
    return;
  }

  try {
    const res = await api.get(`/publik/produk/${produkId}`);
    const p = res.data;

    if (!p) {
      document.getElementById('loadingState').innerHTML = '<div class="col-12 text-center text-danger py-5">Produk tidak ditemukan atau belum disetujui.</div>';
      return;
    }

    document.getElementById('produkNama').innerText = p.nama_produk;
    document.getElementById('produkHarga').innerText = ui.formatRupiah(p.harga);
    document.getElementById('produkDeskripsi').innerText = p.deskripsi || 'Tidak ada deskripsi rinci.';
    document.getElementById('produkKategori').innerText = p.kategori?.nama_kategori || 'Umum';

    if (p.foto_produk) {
      const img = document.getElementById('produkImage');
      img.src = p.foto_url || p.foto_produk;
      img.classList.remove('d-none');
    } else {
      document.getElementById('produkImage').classList.add('d-none');
      document.getElementById('noImagePlaceholder').classList.remove('d-none');
    }

    // UMKM data
    if (p.umkm) {
      document.getElementById('umkmNamaUsaha').innerText = p.umkm.nama_usaha;
      document.getElementById('umkmKategori').innerText = `Sektor: ${p.umkm.kategori?.nama_kategori || '-'}`;
      document.getElementById('umkmAlamat').innerText = p.umkm.alamat || '-';
      document.getElementById('umkmAvatar').innerText = (p.umkm.nama_usaha || 'U').charAt(0).toUpperCase();

      document.getElementById('umkmDetailLink').href = `/umkm-detail?id=${p.umkm.id}`;

      // Setup WhatsApp Message Link
      let phone = p.umkm.kontak_wa ? p.umkm.kontak_wa.replace(/[^0-9]/g, '') : '';
      if (phone.startsWith('0')) {
        phone = '62' + phone.substring(1);
      }
      const msg = encodeURIComponent(`Halo ${p.umkm.nama_usaha}, saya tertarik dengan produk "${p.nama_produk}" yang terdaftar di KADIN Digital Hub Yogyakarta.`);
      document.getElementById('waButton').href = `https://wa.me/${phone}?text=${msg}`;
    }

    document.getElementById('loadingState').classList.add('d-none');
    document.getElementById('contentState').classList.remove('d-none');

  } catch (err) {
    console.error('Error load detail produk:', err);
    document.getElementById('loadingState').innerHTML = '<div class="col-12 text-center text-danger py-5">Gagal memuat informasi produk. Pastikan backend aktif.</div>';
  }
});
