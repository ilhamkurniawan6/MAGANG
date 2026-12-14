# DESIGN.md — KADIN Digital Hub Kota Yogyakarta

Reading this as: public UMKM curation hub and B2B directory for Yogyakarta MSMEs, buyers, and KADIN administrators, in a civic-institutional editorial style, dial ENERGY 2 / RHYTHM 2 / MOTION 1.

Dial: ENERGY 2 / RHYTHM 2 / MOTION 1

## Brand Identity & Direction

KADIN Digital Hub is the official curation, coaching, and product showcase portal of Kamar Dagang dan Industri (KADIN) Kota Yogyakarta. The visual tone balances institutional credibility (formal navy anchor, clear hierarchy, verified status signals) with warm local commerce (accessible gold accents and real activity photography).

## Color Palette (R-29)

- **Core 1 (Institutional Navy):** `#0B2545` (`--kadin-navy`), hover/light `#133E6D`, dark `#071930`, subtle surface `#F0F4F8`.
- **Core 2 (Slate Neutral):** `#0F172A` main ink, `#475569` secondary ink, `#F8FAFC` page canvas, `#FFFFFF` card surface, `#E2E8F0` / `#CBD5E1` borders.
- **Accent (KADIN Gold):**
  - Graphical & CTA surface accent: `#D4AF37` (`--kadin-gold`) paired with `#071930` dark navy text.
  - Light-background text accent: `#854D0E` (`--kadin-gold-text`), verified `6.85:1` on `#FFFFFF` and `6.55:1` on `#F8FAFC`.
  - Dark-background highlight: `#FDE047` (`11.67:1` on `#0B2545`).
- **Semantic Status Tokens (WCAG AA >= 4.5:1):**
  - Verified / Approved: `#047857` on `#ECFDF5` (`5.21:1`).
  - Pending / Moderation: `#92400E` on `#FFFBEB` (`6.84:1`).
  - Rejected / Closed: `#B91C1C` on `#FEF2F2` (`5.91:1`).

## Typography (R-06)

- **Headings (`Plus Jakarta Sans`):** Chosen for approachable geometric clarity suited to Indonesian civic and UMKM directories.
- **Body (`Inter`):** Chosen for high legibility on dense pricing, specification, and moderation tables.
- **Section Kickers:** Uppercase category labels use `letter-spacing: 0.06em` and `--kadin-gold-text` (`#854D0E`) to separate section metadata from `<h2>` titles without enclosing them in pill badges.

## Surface, Elevation & Purpose-Gate Decisions (R-01 to R-31)

- **Navigation & Footer Partials (R-24, R-05):** All 7 public pages share `partials/public-navbar.blade.php` and `partials/public-footer.blade.php` so navigation links (`Beranda`, `Katalog Produk`, `Program & Pembinaan`, `Tentang Hub`) and authenticated `Dashboard` state remain identical everywhere.
- **Glassmorphism Cap (R-10):** `backdrop-filter: blur` is restricted to at most 2 overlay surfaces: `.hero-stats-panel` over the hero photograph and `.sidebar-overlay` drawer scrim. Sticky bars (`.public-navbar`, `.dashboard-topbar`) use solid high-contrast surfaces.
- **Button Arrows (R-08):** Directional arrows (`bi-arrow-right`, `bi-arrow-left`) appear only on page navigation/drilldown links (`Lihat Semua`, `Detail`, `Kembali`), omitted on static form submit buttons.
- **Badges (R-09):** Decorative eyebrow pills above `<h1>` are omitted; badges are reserved exclusively for real verification, curation, and Skor Lestari status.
- **Motion & Slideshow (R-19, R-39):** `MOTION 1` uses crisp hover elevation and a crossfading hero slideshow with an explicit pause/play control and full `@media (prefers-reduced-motion: reduce)` fallback.
- **Resilience & Image Fallbacks (R-27, R-40):** Every product `<img>` carries explicit dimensions (`width`/`height`) and an `onerror` fallback to a clean neutral placeholder so broken images never show a broken-image icon.
