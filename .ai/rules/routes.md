---
paths:
  - routes/web.php
---

# Routes

## Route publik memakai slug binding
Route publik bind via slug (`{post:slug}`, `{category:slug}`); jangan expose ID di URL publik.
Taruh route spesifik sebelum catch-all `show` (urutan saat ini: index → category → preview → show) dan pertahankan nama route `home`, `blog.*`, `sitemap`, `feeds.main`.
Perubahan slug post sudah ditangani 301 oleh middleware `RedirectLegacyPostSlug` — jangan duplikasi logika redirect di controller.
