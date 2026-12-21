# Rangkuman Evaluasi PRD KADIN Digital Hub

**Dokumen yang dievaluasi:** PRD KADIN Digital Hub untuk UMKM Binaan, versi 1.0  
**Project:** `MAGANG`  
**Tanggal evaluasi:** 21 Desember 2026

## Kesimpulan singkat

PRD **sudah sesuai dengan visi dan modul inti project**, terutama katalog UMKM, verifikasi dan moderasi, program pembinaan, Skor KADIN Lestari, peluang bisnis, serta WhatsApp Bot. Bahkan, project sudah memiliki beberapa fitur yang di PRD masih direncanakan untuk fase lanjutan.

Namun, PRD **belum sepenuhnya menggambarkan implementasi saat ini**. Perbedaan paling penting ada pada arsitektur frontend, cakupan halaman, pengelolaan peluang bisnis oleh admin, proses pendaftaran buyer, detail rumus Skor Lestari, dan kanal notifikasi. Sebaiknya PRD direvisi dan disepakati dengan pembimbing/stakeholder sebelum dijadikan acuan final.

## Kesesuaian yang sudah baik

- **UMKM Hub Fase 1:** pendaftaran UMKM, verifikasi admin, pengelolaan profil dan produk, moderasi produk, serta katalog publik sudah tercermin pada route dan tes project.
- **Program & pembinaan:** program publik, pendaftaran peserta, pengelolaan program oleh admin, dan pencatatan pembinaan tersedia.
- **Skor KADIN Lestari:** ada tiga komponen, level Bronze/Silver/Gold, verifikasi praktik lingkungan, dan hitung ulang harian.
- **Peluang bisnis:** buyer dapat memublikasikan kebutuhan, UMKM dapat menyatakan minat, dan buyer dapat melihat calon UMKM.
- **WhatsApp:** tersedia webhook dan simulator Bot; alur produk melalui pesan tetap melewati moderasi.
- **Pemisahan peran:** API memakai Sanctum dan middleware role untuk Admin, UMKM, dan Buyer. Katalog publik dapat diakses tanpa login.

Rujukan implementasi: [routes/api.php](./routes/api.php), [routes/web.php](./routes/web.php), [SkorLestariService.php](./app/Services/SkorLestariService.php), dan tes di [tests/Feature](./tests/Feature).

## Ketidaksesuaian dan kekurangan yang perlu ditangani

### Prioritas tinggi - revisi PRD agar sesuai implementasi

1. **Arsitektur frontend berbeda.** PRD menyebut frontend terpisah dari backend Laravel API, menggunakan HTML/CSS/Bootstrap/JavaScript. Project saat ini merender halaman memakai Blade dalam aplikasi Laravel, dengan Vite, Tailwind, dan CSS khusus. Tentukan apakah arsitektur yang disepakati adalah Laravel monolitik dengan API internal, atau frontend terpisah; lalu samakan PRD dan rencana deployment.
2. **Jumlah dan daftar halaman sudah berubah.** PRD menyebut 16 halaman, sedangkan terdapat sekitar 23 halaman Blade yang dirutekan, termasuk halaman registrasi UMKM, foto kegiatan, dan simulator WA Bot. Perbarui sitemap, daftar deliverable, dan status tiap halaman di PRD.
3. **Admin belum punya CRUD penuh untuk peluang bisnis.** PRD menyebut admin mengelola peluang bisnis. Endpoint admin saat ini menyediakan daftar dan perubahan status; pembuatan peluang tersedia di endpoint Buyer. Tegaskan apakah Admin juga perlu membuat, mengedit, dan menghapus peluang. Jika iya, tambahkan ke kriteria penerimaan dan roadmap.
4. **Alur pendaftaran Buyer belum ditentukan.** Buyer memiliki dashboard dan dapat membuat peluang, tetapi belum ditemukan alur/API pendaftaran Buyer. PRD perlu menetapkan siapa yang membuat akun Buyer, siapa yang memverifikasi, data profil yang wajib, dan status akun sebelum dapat memublikasikan peluang.
5. **Kanal notifikasi tidak cocok dengan kebutuhan produksi PRD.** PRD menetapkan email sebagai kanal utama yang stabil, tetapi implementasi yang ditemukan berfokus pada notifikasi WhatsApp dan belum menunjukkan pengiriman email. Putuskan kanal yang benar-benar akan dirilis, aturan fallback, kejadian yang memicu notifikasi, serta status implementasinya.
6. **Definisi Skor Lestari belum konsisten.** PRD menyebut aktivitas login/update profil sebagai data pertumbuhan usaha. Rumus implementasi saat ini menggunakan produk baru, rasio persetujuan produk, kelengkapan profil, catatan pembinaan/kehadiran program, dan praktik lingkungan - bukan aktivitas login/update profil. PRD juga belum menetapkan bobot, ambang level, periode data, serta perlakuan data yang belum tersedia. Cantumkan rumus final yang disetujui agar hasil skor dapat dijelaskan dan tidak menyesatkan UMKM.

### Prioritas menengah - perjelas scope dan kriteria penerimaan

7. **Fitur lanjutan sudah muncul di project.** Ada endpoint/halaman rekomendasi program dan rekomendasi UMKM untuk peluang bisnis, sementara PRD menempatkan rekomendasi AI dan matching otomatis sebagai fase lanjutan. Tegaskan apakah yang tersedia sekarang adalah rekomendasi berbasis aturan, AI, demo, atau produksi; bedakan dengan jelas dari matching otomatis dan jangan mengklaim integrasi eksternal aktif tanpa verifikasi konfigurasi.
8. **Database dan storage perlu disepakati.** `.env.example` mengarah ke PostgreSQL, sementara README menyebut MySQL. Storage project memakai disk lokal secara default dan beralih ke MinIO bila konfigurasi tersedia. Pilih database resmi untuk pengembangan/produksi, perbaiki dokumentasi setup, serta jelaskan apakah MinIO wajib pada rilis atau hanya opsi.
9. **Kriteria sukses perlu terukur dan sesuai peran.** Kriteria PRD masih umum. Tambahkan angka/ambang yang realistis untuk onboarding, produk yang lolos moderasi, penggunaan program, peluang bisnis, dan keberhasilan demo. Pisahkan akses Publik (tanpa login) dari peran yang memang login; jangan menyebut semua empat aktor harus login.
10. **Tambahkan kebutuhan operasional dan keamanan.** Jelaskan kepemilikan dan masa retensi data, privasi kontak UMKM, batas akses data buyer, audit log perubahan verifikasi/moderasi/skor, validasi file upload, perlindungan webhook WhatsApp, pembatasan request, backup, serta mekanisme reset/revokasi token. PRD saat ini belum memberi kriteria penerimaan terukur untuk hal-hal tersebut.

## Rekomendasi revisi dokumen

1. Tambahkan matriks **kebutuhan PRD ke endpoint/halaman project ke status**: selesai, sebagian, belum ada, atau perlu keputusan stakeholder.
2. Perbarui arsitektur, sitemap, stack database/storage, dan daftar fitur yang sudah bergeser fase.
3. Tetapkan keputusan tertulis untuk CRUD peluang oleh admin, onboarding Buyer, kanal notifikasi produksi, dan rumus Skor Lestari.
4. Ubah setiap kebutuhan prioritas menjadi kriteria penerimaan yang bisa diuji, termasuk hak akses dan hasil ketika input tidak valid.
5. Cantumkan dependensi eksternal dan status operasionalnya: gateway WhatsApp, OpenRouter, email, MinIO, serta environment yang tersedia.

## Catatan verifikasi project

Tes otomatis terakhir menghasilkan **47 dari 48 tes lulus**. Satu tes gagal karena teks balasan webhook untuk nomor WhatsApp yang belum terdaftar berbeda dari teks yang diharapkan tes (`WablasWebhookTest::test_nomor_belum_terdaftar_dapat_pesan_penolakan`). Ini adalah ketidaksamaan ekspektasi tes dengan respons saat ini, bukan bukti bahwa alur produk inti pada PRD tidak tersedia.

## Putusan akhir

**PRD layak sebagai dasar visi produk, tetapi perlu revisi sebelum dianggap sebagai spesifikasi final project.** Fokus revisi pertama: arsitektur aktual, pendaftaran Buyer, kewenangan Admin atas peluang bisnis, notifikasi produksi, rumus Skor Lestari, serta sitemap dan kriteria sukses yang terukur.
