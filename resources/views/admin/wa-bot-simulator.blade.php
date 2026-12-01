@extends('layouts.dashboard', ['role' => 'admin', 'active' => 'wa-bot-simulator', 'title' => 'WA Bot Simulator'])

@push('styles')
  @vite('resources/css/pages/wa-bot-simulator.css')
@endpush

@section('title', 'WhatsApp Bot AI Simulator - KADIN Digital Hub')

@section('content')

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h1 class="h4 fw-bold text-navy mb-1"><i class="bi bi-whatsapp text-success me-2"></i>Simulator WhatsApp Bot Tambah Produk (AI/NLP)</h1>
            <p class="text-secondary small mb-0">Uji coba simulasi payload webhook Wablas & FSM Bot AI tanpa membutuhkan nomor WhatsApp fisik.</p>
          </div>
          <div class="d-flex gap-2">
            <a href="{{ route('admin.moderasi-produk') }}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1">
              <i class="bi bi-box-seam-fill"></i> Cek Moderasi Produk &rarr;
            </a>
          </div>
        </div>

        <div class="row g-4">
          <!-- Kolom Konfigurasi Pengirim & Quick Guide -->
          <div class="col-lg-4">
            <div class="card-clean p-4 h-100 shadow-xs bg-white">
              <h5 class="fw-bold text-navy mb-3" style="font-size: 1rem;"><i class="bi bi-sliders me-2 text-warning"></i> Skenario Simulasi</h5>
              
              <div class="mb-3">
                <label class="form-label small fw-semibold">Pilih UMKM Binaan</label>
                <select class="form-select form-select-sm" id="selectUmkm">
                  <option value="">Memuat data UMKM...</option>
                </select>
                <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Nomor harus cocok dengan UMKM yang terdaftar di database.</small>
              </div>

              <div class="mb-3">
                <label class="form-label small fw-semibold">Nomor WhatsApp Pengirim</label>
                <input type="text" class="form-control form-control-sm" id="inputNomorWa" placeholder="6281234567890">
              </div>

              <hr class="my-3">

              <h6 class="fw-bold text-navy mb-2" style="font-size: 0.88rem;"><i class="bi bi-diagram-3-fill text-primary me-1"></i> Alur FSM Bot AI:</h6>
              <div class="small text-secondary ps-2 mb-3" style="line-height: 1.5; font-size: 0.82rem;">
                <div class="mb-2"><span class="badge bg-secondary me-1">1</span> <strong>Kirim Foto:</strong> Klik tombol kamera / foto contoh.</div>
                <div class="mb-2"><span class="badge bg-secondary me-1">2</span> <strong>Kirim Detail:</strong> Tulis nama produk dan harga bebas (AI mengekstrak entitas).</div>
                <div class="mb-2"><span class="badge bg-secondary me-1">3</span> <strong>Konfirmasi:</strong> Balas <code>OK</code> untuk simpan ke antrean kurasi, atau <code>ULANG</code>.</div>
                <div><span class="badge bg-secondary me-1">4</span> <strong>Batal:</strong> Ketik <code>BATAL</code> kapan saja untuk reset.</div>
              </div>

              <div class="p-3 bg-light rounded-3 border mb-3">
                <small class="text-navy fw-bold d-block mb-1"><i class="bi bi-shield-check text-success me-1"></i> Keamanan Kurasi:</small>
                <small class="text-secondary d-block" style="font-size: 0.76rem;">Produk yang berhasil diinput via bot selalu berstatus <code>menunggu_moderasi</code> sebelum tayang di katalog publik.</small>
              </div>

              <button class="btn btn-sm btn-outline-danger w-100" id="btnResetChat">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Simulasi Chat
              </button>
            </div>
          </div>

          <!-- Kolom WhatsApp Mockup Chat -->
          <div class="col-lg-8">
            <div class="card-clean p-0 overflow-hidden shadow-sm border bg-white">
              <!-- Header Mockup WhatsApp -->
              <div class="p-3 d-flex justify-content-between align-items-center" style="background-color: #075e54; color: #fff;">
                <div class="d-flex align-items-center gap-3">
                  <div class="rounded-circle bg-white text-success d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 42px; height: 42px;">
                    <i class="bi bi-robot fs-5 text-success"></i>
                  </div>
                  <div>
                    <div class="fw-bold lh-1" style="font-size: 1rem;">KADIN Hub WhatsApp Bot (AI)</div>
                    <small class="text-light text-opacity-75" style="font-size: 0.75rem;">
                      <span class="spinner-grow spinner-grow-sm text-warning" style="width: 8px; height: 8px;" role="status"></span>
                      Online | Status Sesi: <strong id="badgeSessionStep" class="badge bg-warning text-dark text-uppercase px-2">idle</strong>
                    </small>
                  </div>
                </div>
                <div>
                  <span class="badge bg-white bg-opacity-25 text-white small px-2 py-1"><i class="bi bi-patch-check-fill me-1 text-warning"></i>Verified Bot</span>
                </div>
              </div>

              <!-- Chat Area Messages -->
              <div class="wa-chat-container" id="chatArea">
                <div class="chat-bubble bot">
                  Halo! Selamat datang di Simulator WhatsApp Bot KADIN Hub 🌿
Silakan pilih UMKM di panel samping lalu kirim foto produk untuk memulai simulasi penambahan produk.
                  <div class="chat-time">Bot System</div>
                </div>
              </div>

              <!-- Input Area Mockup -->
              <div class="p-3 bg-light border-top">
                <!-- Quick Action Buttons -->
                <div class="d-flex gap-2 mb-2 flex-wrap align-items-center">
                  <span class="small text-muted fw-semibold me-1" style="font-size: 0.76rem;">Shortcut Demo:</span>
                  <button type="button" class="btn btn-xs btn-outline-success border bg-white py-1 px-2 rounded-pill quick-pill" onclick="kirimContohFoto('https://images.unsplash.com/photo-1599658880436-c61792e70672?w=500')">
                    <i class="bi bi-camera me-1"></i> [1] Kirim Foto Kerupuk
                  </button>
                  <button type="button" class="btn btn-xs btn-outline-secondary border bg-white py-1 px-2 rounded-pill quick-pill" onclick="isiContoh('Kerupuk Udang Gurih Khas Jogja seharga 15.000')">
                    [2] "Kerupuk Udang 15.000"
                  </button>
                  <button type="button" class="btn btn-xs btn-outline-secondary border bg-white py-1 px-2 rounded-pill quick-pill" onclick="isiContoh('Batik Tulis Motif Parang Rp 350.000')">
                    "Batik Parang 350rb"
                  </button>
                  <button type="button" class="btn btn-xs btn-outline-primary border bg-white py-1 px-2 rounded-pill quick-pill fw-bold" onclick="isiContoh('OK')">
                    [3] "OK"
                  </button>
                  <button type="button" class="btn btn-xs btn-outline-danger border bg-white py-1 px-2 rounded-pill quick-pill" onclick="isiContoh('BATAL')">
                    "BATAL"
                  </button>
                </div>

                <div class="row g-2 align-items-center">
                  <div class="col-auto">
                    <label class="btn btn-outline-secondary btn-sm mb-0 position-relative" title="Unggah Foto dari Komputer">
                      <i class="bi bi-paperclip fs-6"></i>
                      <input type="file" id="fileFotoInput" accept="image/*" class="d-none">
                    </label>
                  </div>
                  <div class="col">
                    <input type="text" class="form-control form-control-sm" id="inputPesanText" placeholder="Ketik pesan WhatsApp atau klik shortcut di atas...">
                  </div>
                  <div class="col-auto">
                    <button class="btn btn-success btn-sm px-3 d-flex align-items-center gap-1" id="btnKirimPesan">
                      <i class="bi bi-send-fill"></i> <span>Kirim</span>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
@endsection

@push('scripts')
  @vite('resources/js/pages/admin/wa-bot-simulator.js')
@endpush
