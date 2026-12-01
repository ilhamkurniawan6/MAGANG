@extends('layouts.dashboard', ['role' => 'umkm', 'active' => 'profil', 'title' => 'Profil Usaha'])

@section('title', 'Profil Usaha - UMKM KADIN Hub')

@section('content')

        <div class="d-flex justify-content-between align-items-center mb-4">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1">Pengaturan Profil Usaha</h1>
            <p class="text-secondary small mb-0">Informasi ini akan ditampilkan di kartu kontak katalog dan halaman detail UMKM.</p>
          </div>
          <span id="badgeStatusHeader"></span>
        </div>

        <div class="row">
          <div class="col-lg-8">
            <div class="card-clean p-4 p-md-5 bg-white">
              <form id="profilForm">
                <div class="row g-3 mb-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold text-secondary">Nama Usaha / Merk Dagang <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="namaUsaha" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold text-secondary">Sektor / Kategori Usaha <span class="text-danger">*</span></label>
                    <select class="form-select" id="kategoriId" required></select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold text-secondary">Nomor WhatsApp Bisnis <span class="text-danger">*</span></label>
                    <input type="tel" class="form-control" id="kontakWa" required placeholder="081234567890">
                    <small class="text-muted" style="font-size: 0.72rem;">Nomor tujuan saat pembeli klik hubungi via WhatsApp.</small>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold text-secondary">Email Resmi Usaha</label>
                    <input type="email" class="form-control" id="emailUsaha" placeholder="kontak@usaha.com">
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-semibold text-secondary">Alamat Gerai / Workshop <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="alamat" rows="2" required></textarea>
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-semibold text-secondary">Deskripsi Singkat Usaha</label>
                    <textarea class="form-control" id="deskripsi" rows="4" placeholder="Jelaskan mengenai spesialisasi produk Anda..."></textarea>
                  </div>
                </div>

                <button type="submit" id="saveBtn" class="btn btn-kadin-primary px-4 py-2">
                  <i class="bi bi-floppy me-1"></i> Simpan Perubahan Profil
                </button>
              </form>
            </div>
          </div>

          <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="card-clean p-4 bg-light">
              <h6 class="fw-bold text-navy mb-2"><i class="bi bi-info-circle-fill text-warning me-1"></i> Ketentuan Verifikasi</h6>
              <p class="small text-secondary mb-2">
                Pastikan nomor WhatsApp dan alamat workshop selalu akurat. Data yang valid mempermudah kurator KADIN memverifikasi usaha Anda dan mempercepat proses transaksi pembeli.
              </p>
              <hr>
              <div class="small text-muted">
                <strong>Catatan:</strong> Perubahan data profil tidak menghapus status verifikasi yang sudah Anda dapatkan.
              </div>
            </div>
          </div>
        </div>
@endsection

@push('scripts')
  @vite('resources/js/pages/umkm/profil.js')
@endpush
