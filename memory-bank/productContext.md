# Product Context — Company Profile (PRIMA Karunia Kreasi)

> Terakhir diperbarui: 2026-12-27. Legenda status: lihat `projectbrief.md`.

## 1. Peran Pengguna

- **Pengunjung publik**: membaca company profile & blog. Tidak ada registrasi — `/register` tidak tersedia (404). `[existing]`
- **Admin tunggal**: gerbang `users.is_admin`; semua pengelolaan lewat panel Filament `cms`. Belum ada role/permission lain. `[existing]`
- User non-admin yang login tidak punya halaman tujuan (`/dashboard` redirect ke `/admin/cms`, lalu 403). `[existing]`

## 2. Sisi Publik [existing]

### Beranda — `GET /` (route `home`, `Front\HomeController`)

- Teks dari `home_contents` (map `section_key => content_value`); fallback statis di view bila row absen (sengaja berbeda dari dummy seeder agar teruji). Klarifikasi (2026-11-29): nilai seed 16 key inti tidak selalu identik dengan fallback view; 8 key section summary Fase A STEP 2 (`clients_*`, `projects_*`, `blog_*`, `faq_*`) sengaja memakai nilai identik dengan fallback `home.blade.php`. `[existing]`
- Urutan section: hero → `#services` → `#clients` → `#projects` → `#blog` → `#about` → `#faq` → `#contact`. `[existing]`
- Kartu layanan generik dari key `service_*_title` dipasangkan dengan `service_*_description`. `[existing]`
- Video hero: embed `youtube-nocookie.com` dan tautan YouTube membaca `hero_video_id` dari `home_contents`; fallback ke `zuEcnUWsWg0` bila row absen atau kosong. Admin mengelola lewat field `ID Video YouTube` pada `ManageHomeContent` dengan validasi 11 karakter. `[existing]` (2026-12-27)
- Section `#blog` sudah menuju `route('blog.index')`; section lain (Services, Clients, Projects, About, FAQ) masih anchor `#…` + TODO `route()` karena halaman detail belum ada. `[planned]` (halaman detail)
- Section Clients/Projects/FAQ memakai fallback `home_contents` (`clients_title`, `clients_text`, dst.) tanpa migration khusus. `[existing]`
- CTA memakai `mailto:` dari `config('mail.from.address')`. `[existing]`

### Blog — `/blog` (route `blog.*`, `Front\BlogController`)

- `blog.index`: post `published()` terbaru, pagination 9 + `withQueryString`, chip kategori (`posts_count` published), fallback judul/deskripsi dari `home_contents` `blog_title`/`blog_text` (hard fallback "Blog & Insight"). `[existing]`
- `blog.show` (`{post:slug}`): breadcrumb, meta (kategori/tanggal/reading time), konten tersanitasi, related posts (kategori sama, maks 3), CTA. Draft/scheduled/future → **404**. `[existing]`
- `blog.category` (`{category:slug}`): arsip per kategori, pagination 9, breadcrumb Home / Blog / <kategori>. `[existing]`
- `blog.preview` (`{post}`, middleware `auth` + `signed`, cek `is_admin` → 403): view show + banner preview + `markAsNoindex()`. `[existing]`

### SEO Organik [existing]

- `HasSEO` + `getDynamicSEOData()` di `Post`; `SEOData` manual di controller publik; render meta/OG/Twitter/canonical.
- JSON-LD: `BlogPosting` + `BreadcrumbList` (post), `Organization`/`WebSite` (beranda).
- `sitemap.xml` via `Front\SitemapController` (statis + kategori + post published).
- RSS `/feed` (`spatie/laravel-feed`, hanya published, limit 20) + `<link rel="alternate">`.
- Redirect 301 slug lama: `post_slug_redirects` + middleware `RedirectLegacyPostSlug`.

## 3. Sisi Admin — panel Filament `cms` (`/admin/cms`) [existing]

- `PostResource`: form 4 tab — Content (title, slug auto saat create, excerpt, RichEditor), Media (featured_image + og_image, editor crop 16:9, output WebP fixed-size), SEO (meta_title, meta_description, canonical_url, noindex), Publish (status `PostStatus`, published_at, kategori, is_featured, reading_time read-only). Tabel: filter status/kategori/featured/trashed, bulk publish/unpublish, Preview (signed URL), soft delete + restore/force.
- `CategoryResource`: CRUD + field SEO; hapus diblokir `CategoryPolicy` bila masih dipakai post (termasuk trashed untuk forceDelete).
- `ManageHomeContent` (halaman Filament, grup navigasi `Content`): form dinamis dari `home_contents` per `group`; bulk update transaksional; key di luar DB diabaikan.
- Widget: `BlogStatsWidget`, `LatestPostsWidget` (5 post terbaru).
- Auth panel: login, password reset, profile. `/login` & `/dashboard` hanya redirect ke panel. `[existing]`

## 4. CMS Expanded — Status [existing/planned]

Keputusan pengguna (2026-11-28): CMS akan diperluas agar mengelola Clients, Projects, FAQ, YouTube ID, dan Navigation.

| Area | Kondisi saat ini | Status |
|---|---|---|
| Clients | Section summary + fallback `home_contents` saja | `[planned]` |
| Projects | Idem | `[planned]` |
| FAQ | Idem | `[planned]` |
| YouTube ID | Dikelola via `home_contents.hero_video_id`; field `ID Video YouTube` di `ManageHomeContent`; fallback `zuEcnUWsWg0` | `[existing]` (Fase A STEP 3) |
| Navigation | Menu publik statis `$publicMenu` di `components/public-layout.blade.php` | `[planned]` |

- Clients/Projects/FAQ/Navigation belum memiliki migration, model, seeder, atau Filament resource khusus. YouTube ID tidak memerlukan tabel baru karena memakai `home_contents` key-value.
- Desain detail Fase B/C (skema, resource, UX) belum ditetapkan — detail lebih lanjut = pembahasan berikutnya dengan pengguna, bukan klaim dari repo.

## 5. Batasan yang Terasa ke Pengguna [existing]

- Logo `images/logo.webp` tanpa alpha (latar `#f7f7f7` menyatu dengan navbar glass). `[unverified]` (historis)
- Kartu artikel tanpa gambar memakai placeholder gradasi (seeder tidak menyertakan file gambar). `[unverified]` (historis)
- Pagination blog memakai style Tailwind bawaan Laravel. `[unverified]` (historis)
- Panel kaca memakai `backdrop-blur-sm`; tanpa `backdrop-filter` tetap terbaca. `[unverified]` (historis)

## 6. Sumber Informasi

- Kode: `routes/web.php`, `app/Http/Controllers/Front/*`, `app/Filament/**`, `resources/views/{home,blog,components}/**`.
- `Task/TASK2.MD`, `Task/TASK3.MD` (keputusan produk); `Memory.md` (historis).
- Verifikasi 2026-11-28: `route:list` (15 route), test suite, grep view (YouTube ID, TODO, fallback keys, `$publicMenu`).
- Pernyataan pengguna 2026-11-28: scope CMS expanded.
