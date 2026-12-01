import './api.js';
import './auth.js';
import './ui.js';

// Navbar publik: tampilkan tombol Dashboard jika pengguna sudah login.
document.addEventListener('DOMContentLoaded', () => window.ui.renderAuthNav());
