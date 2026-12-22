<h1>Hasil Verifikasi Profil UMKM</h1>

<p>Halo {{ $umkm->user->nama }},</p>

@if ($status === 'verified')
    <p>Selamat, profil UMKM <strong>{{ $umkm->nama_usaha }}</strong> telah berhasil diverifikasi oleh Tim KADIN DIY.</p>
    <p>Anda kini dapat mengelola produk, mengikuti program pembinaan, dan mengakses peluang kemitraan bisnis.</p>
@else
    <p>Mohon maaf, profil UMKM <strong>{{ $umkm->nama_usaha }}</strong> belum dapat disetujui saat ini.</p>
    <p>Silakan periksa kembali kelengkapan profil Anda di KADIN Digital Hub.</p>
@endif
