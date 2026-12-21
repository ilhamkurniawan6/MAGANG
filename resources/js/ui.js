/**
 * KADIN Digital Hub - Shared UI Components & Helpers
 * Mengelola komponen UI konsisten di semua halaman & dashboard
 */

const ui = {
    /**
     * Escape karakter HTML untuk mencegah XSS pada render dinamis
     */
    escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, (ch) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[ch]);
    },

    /**
     * Tangani error muat gambar dengan menampilkan placeholder fallback tanpa ikon pecah
     */
    handleImageError(imgEl) {
        if (!imgEl) return;
        imgEl.onerror = null;
        imgEl.classList.add('d-none');
        const fallback = imgEl.parentElement?.querySelector('[data-img-fallback]');
        if (fallback) {
            fallback.classList.remove('d-none');
            fallback.classList.add('d-flex');
        }
    },

    /**
     * Render markup gambar produk dengan dimensi eksplisit dan fallback onerror seragam
     */
    renderProductImage(src, altText = 'Foto produk', {
        imgClass = 'w-100 h-100 object-fit-cover',
        imgStyle = '',
        width = 400,
        height = 180,
        fallbackClass = 'w-100 h-100 align-items-center justify-content-center text-secondary',
        iconClass = 'bi bi-image fs-1',
        fallbackLabel = ''
    } = {}) {
        const safeAlt = this.escapeHtml(altText || 'Foto produk');
        const labelHtml = fallbackLabel ? `<span class="small mt-1">${this.escapeHtml(fallbackLabel)}</span>` : '';
        const fallbackInner = `<i class="${iconClass}" aria-hidden="true"></i>${labelHtml}`;

        if (!src) {
            return `<div class="${fallbackClass} d-flex flex-column" data-img-fallback>${fallbackInner}</div>`;
        }

        const safeSrc = this.escapeHtml(src);
        const styleAttr = imgStyle ? ` style="${imgStyle}"` : '';
        return `<img src="${safeSrc}" alt="${safeAlt}" width="${width}" height="${height}" loading="lazy" decoding="async" class="${imgClass}"${styleAttr} onerror="ui.handleImageError(this)"><div class="${fallbackClass} d-none flex-column" data-img-fallback>${fallbackInner}</div>`;
    },

    /**
     * Sinkronkan tombol Masuk / Daftar UMKM pada navbar publik menjadi tombol Dashboard jika sudah login
     */
    initPublicNavbar() {
        const navContainer = document.getElementById('authNavButtons');
        if (!navContainer || typeof auth === 'undefined' || !auth.isAuthenticated()) return;
        const user = auth.getUser();
        const role = user?.role?.nama_role || '';
        const safeRole = this.escapeHtml(role);
        const dashUrl = this.escapeHtml(auth.getDashboardUrl(role));
        const roleLabel = safeRole ? ` (${safeRole})` : '';
        navContainer.innerHTML = `
          <a href="${dashUrl}" class="btn btn-kadin-primary btn-sm px-3 d-inline-flex align-items-center gap-1">
            <i class="bi bi-speedometer2" aria-hidden="true"></i> Dashboard${roleLabel}
          </a>
        `;
    },

    /**
     * Render badge status dengan warna konsisten dan ikon rapi
     */
    renderBadge(status) {
        if (!status) return '-';
        const s = status.toLowerCase();
        let label = status.replace(/_/g, ' ');
        label = label.charAt(0).toUpperCase() + label.slice(1);

        if (s === 'verified' || s === 'disetujui' || s === 'aktif' || s === 'hadir' || s === 'terbuka') {
            return `<span class="badge-status status-verified"><i class="bi bi-check-circle-fill"></i> ${label}</span>`;
        } else if (s === 'pending' || s === 'menunggu_moderasi' || s === 'terdaftar' || s === 'published') {
            return `<span class="badge-status status-pending"><i class="bi bi-clock-fill"></i> ${label}</span>`;
        } else if (s === 'rejected' || s === 'ditolak' || s === 'nonaktif' || s === 'tidak_hadir' || s === 'ditutup') {
            return `<span class="badge-status status-rejected"><i class="bi bi-x-circle-fill"></i> ${label}</span>`;
        }
        return `<span class="badge-status bg-light text-dark border">${label}</span>`;
    },

    /**
     * Render Badge Level Skor KADIN Lestari (Bronze/Silver/Gold)
     */
    renderLestariBadge(level, score = null) {
        if (!level) return '<span class="badge bg-light text-muted border px-2 py-1">Belum Dinilai</span>';
        const lvl = level.toLowerCase();
        const scoreText = score !== null ? `(${score}/100)` : '';

        if (lvl === 'gold') {
            return `<span class="badge-lestari badge-lestari-gold"><i class="bi bi-trophy-fill text-warning"></i> KADIN Lestari Gold ${scoreText}</span>`;
        } else if (lvl === 'silver') {
            return `<span class="badge-lestari badge-lestari-silver"><i class="bi bi-award-fill text-secondary"></i> KADIN Lestari Silver ${scoreText}</span>`;
        } else if (lvl === 'bronze') {
            return `<span class="badge-lestari badge-lestari-bronze"><i class="bi bi-shield-fill text-warning"></i> KADIN Lestari Bronze ${scoreText}</span>`;
        }
        return `<span class="badge bg-light text-dark">${level}</span>`;
    },

    /**
     * Helper format label tag ramah lingkungan
     */
    renderTagPraktik(tagKey) {
        const labels = {
            'bahan_baku_lokal': 'Bahan Baku Lokal',
            'kemasan_minim_plastik': 'Kemasan Minim Plastik',
            'hemat_energi': 'Efisiensi Energi',
            'pengolahan_limbah': 'Pengolahan Limbah',
            'pewarna_alami': 'Pewarna Alami',
            'organik_alami': 'Organik & Alami',
            'zero_waste': 'Zero Waste / Daur Ulang',
        };
        const label = labels[tagKey] || tagKey.replace(/_/g, ' ');
        return `<span class="tag-ramah-lingkungan"><i class="bi bi-tree-fill"></i> ${label}</span>`;
    },

    /**
     * Format mata uang Rupiah
     */
    formatRupiah(amount) {
        if (amount === null || amount === undefined) return 'Rp 0';
        const num = Number(amount);
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(num);
    },

    /**
     * Format tanggal Indonesia
     */
    formatDate(dateString) {
        if (!dateString) return '-';
        const date = new Date(dateString);
        return new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        }).format(date);
    },

    /**
     * Render Alert Toast dengan animasi halus
     */
    showAlert(message, type = 'success', containerId = 'alert-container') {
        const container = document.getElementById(containerId);
        if (!container) return;

        const bgClass = type === 'success' ? 'alert-success' : type === 'danger' ? 'alert-danger' : 'alert-warning';
        const icon = type === 'success' ? 'check-circle-fill text-success' : type === 'danger' ? 'exclamation-circle-fill text-danger' : 'info-circle-fill text-warning';

        container.innerHTML = `
      <div class="alert ${bgClass} alert-dismissible fade show d-flex align-items-center shadow-sm mb-4 animate-fade-in" role="alert">
        <i class="bi bi-${icon} me-2 fs-5"></i>
        <div class="fw-medium">${message}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    `;

        setTimeout(() => {
            if (container.firstElementChild) {
                container.innerHTML = '';
            }
        }, 6000);
    },

    /**
     * Toggle mobile sidebar drawer
     */
    toggleSidebar() {
        const sidebar = document.querySelector('.dashboard-sidebar');
        const overlay = document.querySelector('.sidebar-overlay');
        if (sidebar) sidebar.classList.toggle('show');
        if (overlay) overlay.classList.toggle('show');
    },

    /**
     * Render Sidebar Dashboard Sesuai Role (Admin, UMKM, Buyer)
     */
    renderDashboardSidebar(activeKey = '') {
        const user = auth.getUser();
        const role = (user?.role?.nama_role || '').toLowerCase();
        const basePath = auth.getRelativePath('');

        let sections = [];

        if (role === 'admin') {
            sections = [
                {
                    title: 'MENU UTAMA',
                    items: [
                        { key: 'dashboard', label: 'Dashboard', icon: 'bi-grid-1x2-fill', href: '/admin/dashboard' },
                        { key: 'verifikasi-umkm', label: 'Verifikasi UMKM', icon: 'bi-building-check', href: '/admin/verifikasi-umkm' },
                        { key: 'moderasi-produk', label: 'Moderasi Produk', icon: 'bi-box-seam-fill', href: '/admin/moderasi-produk' },
                        { key: 'buyers', label: 'Akun Buyer', icon: 'bi-person-plus-fill', href: '/admin/buyers' }
                    ]
                },
                {
                    title: 'PROGRAM & INISIATIF',
                    items: [
                        { key: 'skor-lestari', label: 'Skor KADIN Lestari', icon: 'bi-tree-fill', href: '/admin/skor-lestari' },
                        { key: 'program', label: 'Program & Pelatihan', icon: 'bi-mortarboard-fill', href: '/admin/program' },
                        { key: 'peluang-bisnis', label: 'Peluang Bisnis B2B', icon: 'bi-briefcase-fill', href: '/admin/peluang-bisnis' },
                        { key: 'foto-kegiatan', label: 'Foto Kegiatan', icon: 'bi-images', href: '/admin/foto-kegiatan' },
                        { key: 'wa-bot-simulator', label: 'WA Bot Simulator (AI)', icon: 'bi-whatsapp', href: '/admin/wa-bot-simulator' }
                    ]
                }
            ];
        } else if (role === 'umkm') {
            sections = [
                {
                    title: 'MENU UTAMA',
                    items: [
                        { key: 'dashboard', label: 'Dashboard', icon: 'bi-grid-1x2-fill', href: '/umkm/dashboard' },
                        { key: 'profil', label: 'Profil Usaha', icon: 'bi-shop', href: '/umkm/profil' },
                        { key: 'produk', label: 'Kelola Produk', icon: 'bi-boxes', href: '/umkm/produk' }
                    ]
                },
                {
                    title: 'PENGEMBANGAN & B2B',
                    items: [
                        { key: 'skor-lestari', label: 'Skor KADIN Lestari', icon: 'bi-tree-fill', href: '/umkm/skor-lestari' },
                        { key: 'program', label: 'Program Pembinaan', icon: 'bi-mortarboard-fill', href: '/umkm/program' },
                        { key: 'peluang-bisnis', label: 'Peluang Bisnis B2B', icon: 'bi-briefcase-fill', href: '/umkm/peluang-bisnis' }
                    ]
                }
            ];
        } else if (role === 'buyer') {
            sections = [
                {
                    title: 'MENU UTAMA',
                    items: [
                        { key: 'dashboard', label: 'Dashboard Buyer', icon: 'bi-grid-1x2-fill', href: '/buyer/dashboard' },
                        { key: 'peluang-bisnis', label: 'Kelola Pengadaan (RFQ)', icon: 'bi-briefcase-fill', href: '/buyer/peluang-bisnis' }
                    ]
                }
            ];
        }

        const menuHtml = sections.map(sec => `
      <div class="sidebar-heading">${sec.title}</div>
      ${sec.items.map(item => `
        <li class="sidebar-item">
          <a href="${item.href}" class="sidebar-link ${item.key === activeKey ? 'active' : ''}">
            <i class="bi ${item.icon}"></i>
            <span>${item.label}</span>
          </a>
        </li>
      `).join('')}
    `).join('');

        const initialLetter = (user?.nama || 'U').charAt(0).toUpperCase();

        return `
      <div class="sidebar-overlay" onclick="ui.toggleSidebar()"></div>
      <aside class="dashboard-sidebar">
        <a href="/" class="sidebar-brand">
          <img src="/images/logo-kadin.jpg" alt="Logo KADIN Kota Yogyakarta" class="me-2 flex-shrink-0 shadow-sm" style="width: 40px; height: 40px; object-fit: contain; background: #ffffff; border-radius: 8px; padding: 3px;">
          <div>
            <div class="lh-1"><span>KADIN</span> Hub</div>
            <small style="font-size: 0.65rem; letter-spacing: 0.08em; color: rgba(255,255,255,0.5);">KOTA YOGYAKARTA</small>
          </div>
        </a>
        <ul class="sidebar-menu">
          ${menuHtml}
        </ul>
        <div class="sidebar-footer">
          <div class="d-flex align-items-center mb-2">
            <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center fw-bold me-2 shadow-sm" style="width: 36px; height: 36px; font-size: 0.95rem;">
              ${initialLetter}
            </div>
            <div class="overflow-hidden me-auto">
              <div class="text-white text-truncate fw-semibold" style="font-size: 0.85rem;">${user?.nama || 'User'}</div>
              <div class="text-secondary text-capitalize" style="font-size: 0.72rem;">${role}</div>
            </div>
          </div>
          <button onclick="auth.logout()" class="btn btn-sm btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2 mt-2" style="font-size: 0.8rem; border-color: rgba(255,255,255,0.2);">
            <i class="bi bi-box-arrow-right"></i> Keluar
          </button>
        </div>
      </aside>
    `;
    },

    /**
     * Render Topbar Dashboard
     */
    renderDashboardTopbar(title = '') {
        const user = auth.getUser();
        return `
      <header class="dashboard-topbar">
        <div class="d-flex align-items-center gap-3">
          <button class="btn btn-sm btn-light border d-lg-none" type="button" onclick="ui.toggleSidebar()" aria-label="Menu">
            <i class="bi bi-list fs-5"></i>
          </button>
          <h1 class="h5 mb-0 fw-bold text-navy">${title}</h1>
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-3">
          <a href="/katalog" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-kadin-outline d-none d-sm-inline-flex align-items-center gap-1">
            <i class="bi bi-globe2" aria-hidden="true"></i> <span class="d-none d-md-inline">Katalog Publik</span>
          </a>
          <span class="text-muted d-none d-sm-inline">|</span>
          <div class="d-flex align-items-center gap-2">
            <span class="badge text-white px-2 py-1 text-capitalize fw-bold" style="background-color: var(--kadin-navy); font-size: 0.75rem;">
              ${user?.role?.nama_role || ''}
            </span>
          </div>
        </div>
      </header>
    `;
    },

    /**
     * Dialog konfirmasi bergaya aplikasi (pengganti window.confirm)
     * Pemakaian: if (!(await ui.confirm('Hapus produk ini?', { variant: 'danger', confirmText: 'Ya, hapus' }))) return;
     */
    confirm(message, { title = 'Konfirmasi', confirmText = 'Ya, lanjutkan', cancelText = 'Batal', variant = 'primary' } = {}) {
        if (typeof bootstrap === 'undefined') return Promise.resolve(window.confirm(message));
        return new Promise((resolve) => {
            const id = 'ui-confirm-modal';
            document.getElementById(id)?.remove();
            document.body.insertAdjacentHTML('beforeend', `
        <div class="modal fade" id="${id}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px">
              <div class="modal-body p-4 text-center">
                <h5 class="fw-bold mb-2" data-role="title"></h5>
                <p class="text-muted mb-4" style="white-space:pre-line" data-role="message"></p>
                <div class="d-flex gap-2 justify-content-center">
                  <button type="button" class="btn btn-light px-4" data-role="cancel"></button>
                  <button type="button" class="btn btn-${variant} px-4" data-role="ok"></button>
                </div>
              </div>
            </div>
          </div>
        </div>`);
            const el = document.getElementById(id);
            el.querySelector('[data-role=title]').textContent = title;
            el.querySelector('[data-role=message]').textContent = message;
            el.querySelector('[data-role=cancel]').textContent = cancelText;
            el.querySelector('[data-role=ok]').textContent = confirmText;
            el.style.zIndex = 1065; // di atas modal lain yang sedang terbuka
            let result = false;
            const modal = new bootstrap.Modal(el);
            el.querySelector('[data-role=ok]').onclick = () => { result = true; modal.hide(); };
            el.querySelector('[data-role=cancel]').onclick = () => modal.hide();
            el.addEventListener('shown.bs.modal', () => {
                const b = document.querySelectorAll('.modal-backdrop');
                b[b.length - 1]?.style.setProperty('z-index', '1060');
            }, { once: true });
            el.addEventListener('hidden.bs.modal', () => { el.remove(); resolve(result); }, { once: true });
            modal.show();
        });
    },

    /**
     * Toast melayang di pojok kanan atas (pengganti window.alert)
     * type: success | danger | warning | info
     */
    toast(message, type = 'success') {
        if (typeof bootstrap === 'undefined') { this.showAlert(message, type); return; }
        let box = document.getElementById('ui-toast-box');
        if (!box) {
            box = document.createElement('div');
            box.id = 'ui-toast-box';
            box.className = 'toast-container position-fixed top-0 end-0 p-3';
            box.style.zIndex = 2000;
            document.body.appendChild(box);
        }
        const bg = { success: 'text-bg-success', danger: 'text-bg-danger', warning: 'text-bg-warning', info: 'text-bg-info' }[type] || 'text-bg-success';
        const el = document.createElement('div');
        el.className = `toast align-items-center border-0 ${bg}`;
        el.setAttribute('role', 'alert');
        el.innerHTML = `<div class="d-flex"><div class="toast-body"></div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button></div>`;
        el.querySelector('.toast-body').textContent = message;
        box.appendChild(el);
        el.addEventListener('hidden.bs.toast', () => el.remove());
        new bootstrap.Toast(el, { delay: 4000 }).show();
    },

    /**
     * Helper alias for menu toggle button in custom headers
     */
    initMenuToggle() {
        const btn = document.getElementById('menu-toggle');
        if (btn) {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleSidebar();
            });
        }
    },

    /**
     * Helper alias for renderSidebar
     */
    renderSidebar(role = '') {
        const container = document.getElementById('sidebar-container') || document.getElementById('sidebarMenu');
        if (container) {
            if (container.id === 'sidebar-container') {
                container.innerHTML = this.renderDashboardSidebar('');
            }
        }
    }
};

window.ui = ui;
window.UI = ui;

// ==========================================
// WIDGET CHATBOT KADIN DIGITAL HUB (N8N + WA)
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
    ui.initPublicNavbar();
    if (document.getElementById('kadin-chat-widget')) return;

    const widgetHTML = `
    <div id="kadin-chat-widget" style="position: fixed; bottom: 24px; right: 24px; z-index: 9999; font-family: system-ui, -apple-system, sans-serif;">
        <div id="kadin-chat-box" style="display: none; width: 350px; height: 450px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 12px 30px rgba(0,0,0,0.18); flex-direction: column; overflow: hidden; margin-bottom: 12px;">
            <div style="background: #0B2545; color: #ffffff; padding: 14px 16px; font-weight: 600; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-size: 15px;">Asisten Virtual KADIN</div>
                    <div style="font-size: 11px; color: #CBD5E1;">Online - AI & WhatsApp Hub</div>
                </div>
                <button type="button" id="kadin-close-btn" aria-label="Tutup asisten virtual" style="background: none; border: none; color: white; font-size: 22px; line-height: 1; min-width: 44px; min-height: 44px; cursor: pointer;">&times;</button>
            </div>
            <div id="kadin-chat-messages" style="flex: 1; padding: 14px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; background: #f8fafc; font-size: 14px; line-height: 1.45;">
                <div style="align-self: flex-start; background: #e2e8f0; color: #0F172A; padding: 10px 13px; border-radius: 14px 14px 14px 2px; max-width: 82%;">
                    Halo! Selamat datang di <b>KADIN Digital Hub DIY</b>. Ada yang bisa saya bantu hari ini?
                </div>
            </div>
            <div style="display: flex; border-top: 1px solid #e2e8f0; background: #ffffff; padding: 10px;">
                <label for="kadin-chat-input" class="visually-hidden">Ketik pertanyaan untuk Asisten Virtual KADIN</label>
                <input type="text" id="kadin-chat-input" placeholder="Ketik pertanyaan Anda..." style="flex: 1; border: 1px solid #cbd5e1; border-radius: 10px; padding: 9px 12px; font-size: 14px;">
                <button type="button" id="kadin-send-btn" style="margin-left: 8px; background: #0B2545; color: white; border: none; border-radius: 10px; padding: 0 16px; min-height: 44px; font-weight: 600; cursor: pointer;">Kirim</button>
            </div>
        </div>
        <div style="display: flex; gap: 10px; justify-content: flex-end;">
            <a href="https://wa.me" target="_blank" rel="noopener noreferrer" style="background: #15803D; color: white; text-decoration: none; border-radius: 50px; padding: 12px 18px; min-height: 44px; font-weight: 600; font-size: 14px; box-shadow: 0 4px 12px rgba(0,0,0,0.18); display: flex; align-items: center; gap: 6px;">
                <i class="bi bi-whatsapp" aria-hidden="true"></i> Chat WA
            </a>
            <button type="button" id="kadin-toggle-btn" style="background: #0B2545; color: white; border: none; border-radius: 50px; padding: 12px 20px; min-height: 44px; font-weight: 600; font-size: 14px; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.18);">
                <i class="bi bi-chat-dots-fill me-1" aria-hidden="true"></i> Tanya Bot
            </button>
        </div>
    </div>`;

    document.body.insertAdjacentHTML('beforeend', widgetHTML);

    const kadinSessionId = 'web-' + (localStorage.getItem('kadin_chat_session') || (() => {
        const id = Math.random().toString(36).substring(2, 12);
        localStorage.setItem('kadin_chat_session', id);
        return id;
    })());

    const box = document.getElementById('kadin-chat-box');
    const input = document.getElementById('kadin-chat-input');
    const messages = document.getElementById('kadin-chat-messages');

    const toggleBtn = document.getElementById('kadin-toggle-btn');
    const toggleChat = () => {
        const isOpen = box.style.display === 'none' || box.style.display === '';
        box.style.display = isOpen ? 'flex' : 'none';
        toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        if (isOpen) {
            input.focus();
        } else {
            toggleBtn.focus();
        }
    };

    toggleBtn.setAttribute('aria-expanded', 'false');
    toggleBtn.addEventListener('click', toggleChat);
    document.getElementById('kadin-close-btn').addEventListener('click', toggleChat);
    box.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && box.style.display === 'flex') {
            toggleChat();
        }
    });

    const sendMessage = async () => {
        const text = input.value.trim();
        if (!text) return;

        messages.innerHTML += `<div style="align-self: flex-end; background: #1e40af; color: white; padding: 10px 13px; border-radius: 14px 14px 2px 14px; max-width: 82%; white-space: pre-wrap;">${text}</div>`;
        input.value = '';
        messages.scrollTop = messages.scrollHeight;

        const loadingId = 'loading-' + Date.now();
        messages.innerHTML += `<div id="${loadingId}" style="align-self: flex-start; color: #64748b; font-size: 12px;">Asisten sedang mengetik...</div>`;
        messages.scrollTop = messages.scrollHeight;

        try {
            const response = await fetch('/api/chat-web', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: text, sessionId: kadinSessionId })
            });

            const data = await response.json();
            document.getElementById(loadingId).remove();

            const botReply = (data.reply || 'Maaf, bot tidak memberikan respons.').replace(/\n/g, '<br>');
            messages.innerHTML += `<div style="align-self: flex-start; background: #e2e8f0; color: #1e293b; padding: 10px 13px; border-radius: 14px 14px 14px 2px; max-width: 82%;">${botReply}</div>`;
        } catch (error) {
            document.getElementById(loadingId).remove();
            messages.innerHTML += `<div style="align-self: flex-start; background: #fee2e2; color: #b91c1c; padding: 10px 13px; border-radius: 12px; font-size: 12px;">Gagal terhubung ke n8n. Pastikan workflow n8n sudah di-Publish.</div>`;
        }
        messages.scrollTop = messages.scrollHeight;
    };

    document.getElementById('kadin-send-btn').addEventListener('click', sendMessage);
    input.addEventListener('keypress', (e) => { if (e.key === 'Enter') sendMessage(); });
});

