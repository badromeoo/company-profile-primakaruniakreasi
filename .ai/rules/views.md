---
paths:
  - 'resources/views/**'
---

# Views

## Pertahankan layout publik, SEO, dan design tokens
Halaman publik memakai komponen `x-public-layout` (props `title`, `description`, `noindex`, `seo`) — jangan membuat shell head/footer duplikat per halaman.
Tipografi publik memakai design token `text-hero|h2|h3|lead|body|meta` (didefinisikan di `tailwind.config.js`); tag font hanya lewat `<x-font-links />` (fonts.bunny.net).
Tag SEO dirender via package + prop `seo`/`seoData` — jangan menulis meta tag manual di view publik.

## Copywriting halaman publik berbahasa Indonesia
Copy halaman publik (beranda, blog, CTA, menu, label tombol) yang baru ditulis dalam Bahasa Indonesia.
Konten dinamis dari database (`home_contents`, post) mengikuti isi yang dikelola admin — rule ini mencakup copy statis/fallback di view, bukan isi DB.
Sebagian fallback/teks existing masih Inggris dan dikunci test; terapkan Bahasa Indonesia pada copy baru — jangan mass-replace tanpa persetujuan.
