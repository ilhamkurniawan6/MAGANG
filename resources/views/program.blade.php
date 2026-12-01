@extends('layouts.public')

@section('title', 'Program & Pembinaan UMKM - KADIN Digital Hub')
@section('description', 'Daftar pelatihan, seminar, dan pendampingan resmi dari KADIN Kota Yogyakarta untuk UMKM binaan.')

@section('content')
  <!-- Header -->
  <header class="py-5 bg-light border-bottom">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white border border-secondary border-opacity-25 text-navy small mb-2">
            <i class="bi bi-mortarboard-fill text-warning"></i> Pengembangan Kapasitas Usaha
          </div>
          <h1 class="h3 fw-bold text-navy mb-2">Program Pelatihan & Pembinaan UMKM</h1>
          <p class="text-secondary mb-0">Inisiatif resmi KADIN Kota Yogyakarta untuk meningkatkan daya saing, standarisasi mutu, dan literasi ekspor mitra binaan.</p>
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
          <a href="{{ route('register-umkm') }}" class="btn btn-kadin-primary btn-sm px-3">
            <i class="bi bi-building me-1"></i> Gabung Jadi UMKM Binaan
          </a>
        </div>
      </div>
    </div>
  </header>

  <main class="py-5">
    <div class="container">
      <div class="row g-4" id="programListContainer">
        <div class="col-12 text-center py-5">
          <div class="spinner-border text-navy" role="status"></div>
        </div>
      </div>
    </div>
  </main>
@endsection

@push('scripts')
  @vite('resources/js/pages/program.js')
@endpush
