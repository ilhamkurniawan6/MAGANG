/**
 * Skrip halaman: /umkm/skor-lestari
 * (dipindah dari <script> inline di resources/views/umkm/skor-lestari.blade.php)
 */

document.addEventListener('DOMContentLoaded', async () => {
  if (!ui.initDashboard()) return;

  loadSkorLestari();

  // Form Submit
  document.getElementById('praktikForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('savePraktikBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';

    const selectedTags = Array.from(document.querySelectorAll('input[name="tags"]:checked')).map(c => c.value);

    try {
      await api.post('/umkm/praktik-ramah-lingkungan', { tags: selectedTags });
      ui.showAlert('Praktik ramah lingkungan berhasil disimpan dan Skor Lestari telah diperbarui!', 'success');
      loadSkorLestari();
    } catch (err) {
      console.error('Error save praktik:', err);
      ui.toast(err.message || 'Gagal menyimpan praktik ramah lingkungan.', 'danger');
    } finally {
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-floppy me-1"></i> Simpan Pilihan Praktik Ramah Lingkungan';
    }
  });
});

async function loadSkorLestari() {
  try {
    const res = await api.get('/umkm/skor-lestari');
    const d = res.data;
    const b = d.breakdown;

    document.getElementById('scoreNumber').innerText = d.skor_lestari ?? 0;
    document.getElementById('scoreLevelBadge').innerHTML = ui.renderLestariBadge(d.level, d.skor_lestari);
    document.getElementById('headerBadgeLevel').innerHTML = ui.renderLestariBadge(d.level, d.skor_lestari);
    document.getElementById('calcTime').innerText = `Terakhir dihitung: ${ui.formatDate(d.calculated_at)}`;

    // Breakdown 1
    document.getElementById('scoreKomp1Text').innerText = `${b.pertumbuhan_usaha.skor_mentah} / 100`;
    document.getElementById('progressKomp1').style.width = `${b.pertumbuhan_usaha.skor_mentah}%`;
    document.getElementById('detailKomp1').innerText = b.pertumbuhan_usaha.detail;

    // Breakdown 2
    document.getElementById('scoreKomp2Text').innerText = `${b.intensitas_pembinaan.skor_mentah} / 100`;
    document.getElementById('progressKomp2').style.width = `${b.intensitas_pembinaan.skor_mentah}%`;
    document.getElementById('detailKomp2').innerText = `${b.intensitas_pembinaan.detail} (${b.intensitas_pembinaan.sinyal_admin})`;

    // Breakdown 3
    document.getElementById('scoreKomp3Text').innerText = `${b.praktik_ramah_lingkungan.skor_mentah} / 100`;
    document.getElementById('progressKomp3').style.width = `${b.praktik_ramah_lingkungan.skor_mentah}%`;
    document.getElementById('detailKomp3').innerText = b.praktik_ramah_lingkungan.detail;

    // Checkbox tags
    const tags = b.praktik_ramah_lingkungan.tags || [];
    document.querySelectorAll('input[name="tags"]').forEach(chk => {
      chk.checked = tags.includes(chk.value);
    });

    // Verification Status Badge
    const isVerif = b.praktik_ramah_lingkungan.terverifikasi;
    document.getElementById('verifStatusBadge').innerHTML = isVerif ?
      '<span class="badge bg-success bg-opacity-10 text-success border border-success"><i class="bi bi-patch-check-fill"></i> Terverifikasi Admin</span>' :
      '<span class="badge bg-warning bg-opacity-10 text-warning border border-warning"><i class="bi bi-clock"></i> Belum Diverifikasi</span>';

  } catch (err) {
    console.error('Error load skor lestari:', err);
    ui.showAlert('Gagal memuat Skor KADIN Lestari.', 'danger');
  }
}
