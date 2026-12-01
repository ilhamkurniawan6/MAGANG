/**
 * Skrip halaman: /umkm/dashboard
 * (dipindah dari <script> inline di resources/views/umkm/dashboard.blade.php)
 */

document.addEventListener('DOMContentLoaded', async () => {
  if (!ui.initDashboard()) return;

  try {
    const res = await api.get('/umkm/dashboard');
    const d = res.data;
    const u = d.umkm;

    if (u) {
      document.getElementById('umkmNamaUsahaText').innerText = u.nama_usaha;
      document.getElementById('infoKategori').innerText = u.kategori?.nama_kategori || '-';
      document.getElementById('infoStatusBadge').innerHTML = ui.renderBadge(u.status_verifikasi);
      document.getElementById('infoKontak').innerText = u.kontak_wa || '-';
      document.getElementById('infoEmail').innerText = u.email_usaha || '-';

      // Verification banner
      const vBanner = document.getElementById('verificationBanner');
      if (u.status_verifikasi === 'pending') {
        vBanner.innerHTML = `
          <div class="alert alert-warning d-flex align-items-center shadow-xs" role="alert">
            <i class="bi bi-clock-history fs-4 me-3 text-warning"></i>
            <div>
              <strong>Profil Usaha Sedang Ditinjau Admin:</strong> Data registrasi Anda sedang diverifikasi oleh kurator KADIN Kota Yogyakarta. Produk Anda dapat diinput namun baru tayang di katalog setelah diverifikasi.
            </div>
          </div>
        `;
      } else if (u.status_verifikasi === 'rejected') {
        vBanner.innerHTML = `
          <div class="alert alert-danger d-flex align-items-center shadow-xs" role="alert">
            <i class="bi bi-x-circle-fill fs-4 me-3 text-danger"></i>
            <div>
              <strong>Pendaftaran Ditolak:</strong> ${u.catatan_verifikasi || 'Silakan lengkapi atau perbaiki profil usaha Anda.'}
              <a href="/umkm/profil" class="alert-link ms-2">Perbaiki Profil &rarr;</a>
            </div>
          </div>
        `;
      }

      // Skor Lestari
      document.getElementById('statSkorLestari').innerText = `${u.skor_lestari || 0} / 100`;
      document.getElementById('statLestariLevel').innerHTML = ui.renderLestariBadge(u.level_lestari);

      // Praktik ramah lingkungan
      const pContainer = document.getElementById('infoPraktikContainer');
      if (u.praktik_ramah_lingkungan && u.praktik_ramah_lingkungan.length > 0) {
        pContainer.innerHTML = u.praktik_ramah_lingkungan.map(p => ui.renderTagPraktik(p)).join('');
      } else {
        pContainer.innerHTML = '<span class="text-muted small">Belum mengklaim praktik ramah lingkungan.</span>';
      }
    }

    // Load AI Program Recommendations (Fase 3)
    try {
      const aiRes = await api.get('/umkm/rekomendasi-program');
      const aiRecs = aiRes.data || [];
      const recContainer = document.getElementById('aiRekomendasiCards');

      if (aiRecs.length > 0) {
        recContainer.innerHTML = aiRecs.map(r => {
          const p = r.program;
          return `
            <div class="col-md-4">
              <div class="card h-100 border rounded-3 p-3 shadow-xs bg-white d-flex flex-column justify-content-between">
                <div>
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold">${p.jenis || 'Pelatihan'}</span>
                    <span class="small text-muted" style="font-size: 0.75rem;"><i class="bi bi-calendar3 me-1"></i>${p.tanggal_mulai ? p.tanggal_mulai.substring(0, 10) : '-'}</span>
                  </div>
                  <h6 class="fw-bold text-navy mb-2" style="font-size: 0.95rem;">${p.judul}</h6>
                  <div class="p-2 rounded bg-light border-start border-3 border-warning mb-3">
                    <small class="text-dark d-block fw-semibold" style="font-size: 0.78rem;"><i class="bi bi-magic text-warning me-1"></i> Alasan AI:</small>
                    <small class="text-secondary" style="font-size: 0.76rem;">${r.alasan}</small>
                  </div>
                </div>
                <button class="btn btn-sm btn-kadin-gold w-100 py-1" onclick="daftarProgram(${p.id})">
                  <i class="bi bi-check-circle me-1"></i> Daftar Program
                </button>
              </div>
            </div>
          `;
        }).join('');
      } else {
        recContainer.innerHTML = `
          <div class="col-12">
            <div class="alert alert-light border text-center py-3 mb-0 small text-secondary">
              Saat ini belum ada program baru yang tersedia untuk diikuti.
            </div>
          </div>
        `;
      }
    } catch (aiErr) {
      console.error('Error fetching AI recommendations:', aiErr);
      document.getElementById('aiRekomendasiCards').innerHTML = `
        <div class="col-12">
          <div class="alert alert-light border text-center py-2 mb-0 small text-muted">
            Jelajahi program terbaru di menu Program & Pembinaan.
          </div>
        </div>
      `;
    }

    // Stats Produk
    document.getElementById('statProdukDisetujui').innerText = d.produk_stats?.disetujui || 0;
    document.getElementById('statProdukPending').innerText = d.produk_stats?.menunggu_moderasi || 0;

    // Program Diikuti
    try {
      const progRes = await api.get('/umkm/program');
      const myProg = (progRes.data || []).filter(p => p.peserta_status);
      document.getElementById('statProgramDiikuti').innerText = myProg.length;
    } catch (e) {
      document.getElementById('statProgramDiikuti').innerText = '0';
    }

    // Recent Produk Table
    const pTable = document.getElementById('tableProdukUmkm');
    if (d.recent_produk && d.recent_produk.length > 0) {
      pTable.innerHTML = d.recent_produk.map(p => `
        <tr>
          <td>
            ${p.foto_produk ? 
              `<img src="${p.foto_url || p.foto_produk}" class="rounded border object-fit-cover" style="width: 44px; height: 44px;" alt="foto">` :
              `<div class="rounded bg-light border d-flex align-items-center justify-content-center text-muted" style="width: 44px; height: 44px;"><i class="bi bi-image"></i></div>`
            }
          </td>
          <td class="fw-semibold text-navy">${p.nama_produk}</td>
          <td><span class="badge bg-light text-dark border">${p.kategori?.nama_kategori || '-'}</span></td>
          <td class="fw-bold text-navy">${ui.formatRupiah(p.harga)}</td>
          <td>${ui.renderBadge(p.status)}</td>
          <td class="text-end">
            <a href="/umkm/produk" class="btn btn-sm btn-kadin-outline py-1 px-2" style="font-size: 0.78rem;">Kelola</a>
          </td>
        </tr>
      `).join('');
    } else {
      pTable.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Belum ada produk yang ditambahkan.</td></tr>';
    }

  } catch (err) {
    console.error('Error loading UMKM dashboard:', err);
    ui.showAlert('Gagal memuat data dashboard.', 'danger');
  }
});

window.daftarProgram = async (programId) => {
  if (!(await ui.confirm('Apakah Anda yakin ingin mendaftar ke program ini?', {
    title: 'Daftar Program', confirmText: 'Ya, daftar'
  }))) return;
  try {
    await api.post(`/umkm/program/${programId}/daftar`);
    ui.showAlert('Pendaftaran program berhasil dikirim!', 'success');
    setTimeout(() => location.reload(), 1200);
  } catch (err) {
    ui.showAlert(err.data?.message || 'Gagal mendaftar program.', 'danger');
  }
};
