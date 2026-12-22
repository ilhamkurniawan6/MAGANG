<h1>Hasil Moderasi Produk</h1>

<p>Halo {{ $produk->umkm->user->nama }},</p>

@if ($produk->status === 'disetujui')
    <p>Produk <strong>{{ $produk->nama_produk }}</strong> telah disetujui oleh Kurator KADIN dan kini tayang di Katalog Publik.</p>
@else
    <p>Produk <strong>{{ $produk->nama_produk }}</strong> belum disetujui oleh Kurator KADIN.</p>
    <p>Silakan periksa kembali foto dan deskripsi produk Anda.</p>
@endif
