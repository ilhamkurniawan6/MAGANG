@extends('layouts.public')

@section('title', 'Detail Produk - KADIN Digital Hub')

@section('nav_action')
      <div class="d-flex align-items-center gap-2 ms-auto">
        <a href="{{ route('katalog') }}" class="btn btn-sm btn-kadin-outline"><i class="bi bi-arrow-left"></i> Kembali ke Katalog</a>
      </div>
@endsection

@section('content')
  <!-- Content -->
  <main class="py-5" id="mainContainer">
    <div class="container">
      <div class="row justify-content-center" id="loadingState">
        <div class="col-12 text-center py-5">
          <div class="spinner-border text-navy" role="status"></div>
          <div class="text-secondary mt-2">Memuat detail produk...</div>
        </div>
      </div>

      <div class="row g-5 d-none" id="contentState">
        <!-- Foto Produk -->
        <div class="col-lg-5">
          <div class="card-clean p-2 bg-light text-center overflow-hidden" style="min-height: 380px; display: flex; align-items: center; justify-content: center;">
            <img id="produkImage" src="" alt="Foto Produk" class="img-fluid rounded" style="max-height: 400px; object-fit: contain;">
            <div id="noImagePlaceholder" class="text-muted d-none py-5">
              <i class="bi bi-image fs-1 d-block mb-2"></i>
              <span>Foto tidak tersedia</span>
            </div>
          </div>
        </div>

        <!-- Info Produk & Profil UMKM -->
        <div class="col-lg-7">
          <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge bg-secondary text-white" id="produkKategori">-</span>
            <span class="badge-status status-verified"><i class="bi bi-patch-check-fill"></i> Terverifikasi KADIN</span>
          </div>

          <h1 class="h2 fw-bold text-navy mb-2" id="produkNama">-</h1>
          <div class="h3 fw-bold text-warning mb-4" id="produkHarga">-</div>

          <div class="card-clean p-3 mb-4 bg-light">
            <h6 class="fw-bold text-navy mb-2">Deskripsi Produk</h6>
            <p class="text-secondary mb-0" id="produkDeskripsi" style="white-space: pre-line;">-</p>
          </div>

          <!-- Card UMKM Pemilik -->
          <div class="card-clean p-4 border border-warning border-opacity-50 mb-4">
            <div class="d-flex align-items-start gap-3">
              <div class="rounded-circle bg-navy text-white d-flex align-items-center justify-content-center fs-3 fw-bold flex-shrink-0" style="width: 56px; height: 56px; background-color: var(--kadin-navy);" id="umkmAvatar">
                U
              </div>
              <div class="flex-grow-1">
                <div class="d-flex align-items-center gap-2 mb-1">
                  <h5 class="fw-bold text-navy mb-0" id="umkmNamaUsaha">-</h5>
                  <span class="badge-status status-verified" style="font-size: 0.7rem;"><i class="bi bi-check-circle-fill"></i> Verified</span>
                </div>
                <div class="small text-secondary mb-2" id="umkmKategori">-</div>
                <p class="small text-muted mb-2"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <span id="umkmAlamat">-</span></p>
                <div class="d-flex flex-wrap gap-2 pt-2">
                  <a href="#" id="waButton" target="_blank" class="btn btn-success btn-sm px-3 d-inline-flex align-items-center gap-2">
                    <i class="bi bi-whatsapp"></i> Hubungi UMKM via WhatsApp
                  </a>
                  <a href="#" id="umkmDetailLink" class="btn btn-kadin-outline btn-sm px-3">
                    Lihat Profil & Produk Lainnya
                  </a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </main>
@endsection

@push('scripts')
  @vite('resources/js/pages/produk-detail.js')
@endpush
