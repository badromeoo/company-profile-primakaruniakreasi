# Progress — Company Profile

> Terakhir diperbarui: 2026-12-27. Legenda status: lihat `projectbrief.md`.
> Dokumen ini **mendistilasi** `Memory.md` (427 baris), bukan menyalinnya; `Memory.md` tidak diubah.

## 1. Fase Pengembangan Sebelumnya (pra Memory Bank)

Status per tahap didukung heading `SELESAI` di `Task/TASK2.MD`/`Task/TASK3.MD` dan narasi `Memory.md`. `[existing]` — kecuali angka test, yang bersifat `[unverified]` (historis).

| Tahap | Cakupan | Status |
|---|---|---|
| TAHAP 1 | Home contents dinamis: migration, model `HomeContent`, seeder 16 row, admin edit (semula Breeze), beranda publik + fallback | SELESAI |
| TAHAP 2 | Branding & UX publik: background + scrim, panel kaca, logo navbar, preloader vanilla JS, video YouTube, navbar 6 menu + hamburger, font Figtree (`x-font-links`), design tokens tipografi, build/test final | SELESAI (42 test / 155 assertions saat itu) |
| TAHAP 3 STEP 0–1 | Branch `feat-blog`; dependency Filament/SEO/sitemap/feed/sanitizer; panel `cms` `/admin/cms` | SELESAI |
| TAHAP 3 STEP 2 | `users.is_admin`, `posts`, `categories`, enum `PostStatus`, model + observer, factory + seeder idempotent | SELESAI |
| TAHAP 3 STEP 3 | `PostResource` (4 tab), `CategoryResource` + `CategoryPolicy`, widget, integrasi nav Breeze (kini historis — Breeze dihapus) | SELESAI |
| TAHAP 3 STEP 4 | Shell publik `x-public-layout`, `BlogController` + view blog, preview signed, `post-card` | SELESAI |
| TAHAP 3 revisi upload | `ImageOptimizer` WebP fixed-size saat upload, fix state gambar hilang, URL storage relatif, breadcrumb kategori, fix label FilePond | SELESAI |
| TAHAP 3 STEP 5 | SEO: `HasSEO` + JSON-LD, `sitemap.xml`, RSS + alternate, 301 slug redirect | SELESAI |
| TAHAP 3 STEP 6 | Konsolidasi admin ke Filament: `ManageHomeContent`, hapus Breeze, redirect `/login` & `/dashboard`, commit `0d48c10` | SELESAI (68 test / 279 assertions saat itu) |

Evolusi jumlah test `[unverified]` (historis): 28 → 34 → 37 → 41 → 42 → 45 → 53 → 60 → 68 → 75 → 79 → 80 → 93 → **68** (93 dikurangi 35 test Breeze, ditambah 6 test Filament Home Content). Merge `develop` belum dilakukan.

## 2. Fase A — Home Content Management (dimulai 2026-11-29)

Execution plan 4 STEP direview pengguna; Fase A saja (Fase B relational, Fase C Navigation, terjemahan dummy, halaman detail di luar scope). Setiap STEP berhenti menunggu persetujuan.

- **STEP 1 — Seeder additive** (2026-11-29): `HomeContentSeeder` beralih dari `updateOrCreate` ke `firstOrCreate` — re-run hanya menambah row yang belum ada (`section_key` absen), tidak pernah menimpa konten hasil edit admin. Trade-off: perbaikan teks dummy di kode seeder hanya berlaku untuk instalasi fresh. `[existing]`
- Test regresi baru `test_reseeding_does_not_overwrite_admin_edited_content` (ubah `content_value` + `group`, seed ulang, keduanya dipertahankan, count tetap 16); test idempotensi existing dipertahankan tanpa perubahan. `[existing]`
- Verifikasi 2026-11-29: `HomeContentSeederTest` **3 test / 8 assertions lulus**; full suite **69 tests / 281 assertions lulus** (baseline 68/279 → +1 test); `vendor/bin/pint --dirty --format agent` **lulus**. Git diff: 2 file, +27/−1, tanpa file lain di luar scope. `[existing]`
- **STEP 2 — 8 key section summary** (2026-11-29): `HomeContentSeeder` menambah 8 row section summary — `clients_title`/`clients_text`, `projects_title`/`projects_text`, `blog_title`/`blog_text`, `faq_title`/`faq_text` (group `clients`/`projects`/`blog`/`faq`) — nilai dummy = fallback existing `home.blade.php`. Keputusan pengguna: `blog_title` = `Blog` (bukan `Blog & Insight`) — beranda tetap identik; dampak diterima: judul blog index (H1 + meta title) berubah "Blog & Insight" → "Blog" karena `BlogController::index` ikut membaca key ini. Total seeder 16 → 24 row. `[existing]`
- Test STEP 2: 4 count assertion 16 → 24 (3 di `HomeContentSeederTest`, 1 di `FilamentHomeContentTest` baris 101) + test baru `test_section_summary_rows_are_seeded_with_public_fallback_values` (8 mapping key → group → nilai persis). Test idempotensi STEP 1 dipertahankan tanpa pelemahan. `[existing]`
- Verifikasi 2026-11-29 (STEP 2): `HomeContentSeederTest` **4 test / 18 assertions**, `FilamentHomeContentTest` **6/30**, `HomeControllerTest` **5/35** lulus; full suite **70 tests / 291 assertions lulus** (baseline 69/281 → +1 test, +10 assertion); `vendor/bin/pint --dirty --format agent` **lulus**. MariaDB dev **tidak di-seed** (tetap 16 row, batasan pengguna); tanpa commit; tanpa file di luar 3 file plan + memory bank. `[existing]`
- **Commit `2aa3e26`** (2026-11-29): `feat(cms): seed section summaries, make reseeding additive` — memuat STEP 1+2 (3 file, +130/−4); staging diverifikasi sebelum commit. `[existing]`
- **Commit `1a11ec9`** (2026-11-29): `chore(docs): add AI rules, Cline workflow, and memory bank` — memuat 15 file dokumentasi; **kedua commit telah di-push** ke `origin/feat-blog` (oleh pengguna). `[existing]`
- **STEP 3 selesai (2026-12-27)**: CMS hero video ID end-to-end di branch `feat-cms-home-content-video` — row additive `hero_video_id` (`zuEcnUWsWg0`, group `hero`) membuat total seeder **25 row** saat fase tersebut; `ManageHomeContent` memvalidasi TextInput 11 karakter `/^[A-Za-z0-9_-]{11}$/` dengan pesan Indonesia dan mengizinkan kosong untuk fallback; `home.blade.php` membaca key tersebut dengan fallback ID default. Test seeder/admin/beranda ditambah; targeted **19/104 lulus**, full suite **80 tests / 353 assertions lulus** via Docker Compose, Pint dan build sukses; committed @ `3bb66cf` dan di-push. `[existing]`
- **STEP 4 preview admin**: belum diimplementasikan (opsional). `[planned]`

## 3. Penghapusan Dark Mode Public Website (2026-11-29)

- Keputusan pengguna: hapus dark mode public website agar light-only konsisten; scope publik saja; panel Filament tidak disentuh (0 `dark:` di `resources/views/filament`; Filament tidak memakai `tailwind.config.js`). `[existing]`
- Implementasi: `tailwind.config.js` → `darkMode: 'class'` (sebelumnya default `media`); seluruh utilitas `dark:*` dihapus dari 6 view publik (83 baris); vendor pagination Laravel/Livewire tidak disentuh — sisa `dark:`-nya inert (tidak ada mekanisme `.dark` di `<html>`). `[existing]`
- Test: assertion breadcrumb `BlogControllerTest::test_category_page_shows_home_blog_category_breadcrumb` (satu-satunya literal `dark:` di `tests/`) disesuaikan ke markup light-only; ditemukan lewat gate test suite (69/70) — scan inventaris awal tidak memasukkan literal `dark:`. `[existing]`
- Verifikasi 2026-11-29: token multiset proof 6/6; `npm run build` sukses — bundle CSS tanpa `prefers-color-scheme`; full suite **70 tests / 291 assertions lulus**; pint **lulus**; visual verification manual **oleh pengguna** lulus. `[existing]`
- Status Git terkini: perubahan fase ini sudah disertakan dalam commit `edc2ddf` bersama validasi post/optimasi gambar dan telah tersedia di `origin/feat-blog`. `[existing]`

## 4. Verifikasi Terkini [existing] (runtime diverifikasi ulang 2026-12-27)

- `php artisan test --compact` → full suite **95 tests / 464 assertions lulus** via `docker compose run --rm test` setelah Fase B detail pages. Snapshot sebelumnya: 80/353 (STEP 3), 76/332 (`edc2ddf`), 70/291, 68/279.
- `npm run build` → sukses dengan Node 24.15.0: `app-By3XinQg.css` 28.02 kB dan `app-BvRk9kiK.js` 0.00 kB. `npm ci` dan `composer install` mengikuti lockfile tanpa mengubah dependency manifest/lockfile; Docker Compose service `test` memakai SQLite in-memory.
- HTTP live Docker 2026-12-27: `/`, `/services`, `/services/web-development`, `/clients`, `/clients/nusantara-sehat`, `/projects`, `/projects/portal-layanan-nusantara-sehat`, `/about`, `/faq`, `/blog`, `/admin/cms/login`, `/sitemap.xml`, `/feed` → **200**; `/login` → **302**; asset Vite → **200**. Slug tak dikenal → 404. Bukan visual browser E2E; upload admin interaktif belum diuji.
- `route:list --except-vendor` → **35 route** (home, sitemap, feed, 8 route detail pages, 4 blog, redirect login/dashboard, resource/pages Filament) — snapshot 2026-12-27.
- Schema MariaDB dibaca via Boost — snapshot historis. Verifikasi live terbaru memakai SQLite lokal/Docker dan tidak menyentuh MariaDB.
- `origin/feat-blog` = `edc2ddf`; `feat-blog` lokal 1 commit di depan. `feat-cms-home-content-video` + `origin` di `3b128a3`; branch aktif `feat-cms-detail-pages` @ `ebd250d` sinkron dengan `origin`.
- `vite.config.js`/`postcss.config.js` → build Tailwind lewat PostCSS; `@tailwindcss/vite` tak terpakai.

## 5. Known Limitations (distilasi)

- Halaman detail 5 menu sudah tersedia (Fase B, 2026-12-27); Navigation CMS masih statis. `[existing]`
- Logo `images/logo.webp` tanpa alpha (latar `#f7f7f7`). `[unverified]` (historis)
- Seeder post tanpa file gambar → kartu memakai placeholder gradasi. `[unverified]` (historis)
- Upload dibatalkan bisa meninggalkan file orphan di `posts/`/`posts/og/`; belum ada pembersih. `[unverified]` (historis)
- `ImageOptimizer` (GD): guard 30 MP; gambar kecil **di-upscale** ke fixed-size (1600×900 / 1200×630); sejak 2026-12-27 memakai kualitas tertinggi dengan target ≤300 KiB (best-effort bila quality 0 masih oversize). `[existing]`
- Sanitizer membuang atribut non-whitelist (`class`, `style`) — styling khusus editor tidak lolos. `[unverified]` (historis)
- `reading_time` berbasis `Str::wordCount` (ASCII-oriented); konten non-Latin bisa undercount. `[unverified]` (historis)
- Preview signed URL permanen (tanpa expiry); ganti `temporarySignedRoute()` bila perlu batas waktu. `[unverified]` (historis)
- Pagination blog memakai style bawaan Laravel. `[unverified]` (historis)
- Re-run `PostSeeder` mengembalikan konten dummy — bukan mekanisme update admin. `[unverified]` (historis). `HomeContentSeeder` tidak lagi berlaku demikian sejak Fase A STEP 1 (additive `firstOrCreate`, 2026-11-29). `[existing]`
- Fallback `'Blog & Insight'` di `BlogController::index` tidak lagi terpakai selama row `blog_title` ada (Fase A STEP 2; nilai seeder `Blog` per keputusan pengguna) — judul blog index/meta title kini mengikuti DB dan diubah via CMS. `[existing]`
- Akun seeder dummy wajib diganti sebelum staging/production (kredensial tidak dicatat di Memory Bank). `[unverified]` (historis)
- Reset password memakai notification Filament → butuh konfigurasi mail valid di production. `[unverified]` (historis)
- `APP_URL` harus benar di production untuk OG image/sitemap absolut. `[unverified]` (historis)
- Fix FilePond memakai CSS `:has()` — butuh browser modern. `[unverified]` (historis)
- Test suite lulus = runtime 2026-12-27 setelah Fase B (**95 tests / 464 assertions** via Docker Compose); baseline STEP 3 80/353, sebelum STEP 3 76/332 (`edc2ddf`), historis 70/291 (2026-11-29) dan 68/279 (2026-11-28) — bukan jaminan status berkelanjutan. `[existing]`

## 6. Planned & Pending

- `[existing]` Finalisasi light-only + validasi post + optimasi gambar (17 file) sudah committed @ `edc2ddf` dan tersedia di `origin/feat-blog`.
- `[existing]` Dokumentasi Memory Bank sudah committed @ `9aaa8f2`; `feat-blog` sudah di-merge ke `develop` via `3fc9a42`; Docker Compose masuk `691685e`.
- `[existing]` **Fase A STEP 3** — `hero_video_id` end-to-end + validasi TextInput selesai di branch `feat-cms-home-content-video`, committed @ `3bb66cf` dan di-push ke `origin/feat-cms-home-content-video`.
- `[planned]` **Fase A STEP 4** — preview admin (opsional).
- `[existing]` **CMS expanded** — YouTube ID, Services, Clients, Projects, FAQ, About Us selesai; Navigation tersisa untuk Fase C.
- `[existing]` **Fase B Detail Pages** — halaman khusus Services/Clients/Projects/About/FAQ selesai dan terverifikasi (lihat §11).
- `[pending-decision]` `composer remove laravel/breeze`.
- `[pending-decision]` Panel/landing terpisah untuk user non-admin.
- `[existing]` Verifikasi runtime 2026-12-27: full suite **95/464 lulus** via Docker Compose, build sukses (`app-By3XinQg.css`), live all detail pages 200, slug asing 404. `[planned]` Visual browser E2E, upload admin interaktif, dan uji MariaDB live masih belum dilakukan.

## 11. Fase B — Detail Pages & CMS Relasional (2026-12-27)

- Scope user: semua 5 section — Services/Clients/Projects punya index + detail per item, About Us dan FAQ halaman khusus tunggal. `[existing]`
- Tabel/model/factory/seeder additive baru: `services`, `clients`, `projects` (FK `client_id` nullable `nullOnDelete`), `faqs`; semua soft delete, Service/Client/Project `HasSEO` + `scopeActive()`. `[existing]`
- Filament resource group Content: `ServiceResource`, `ClientResource`, `ProjectResource`, `FaqResource`; validasi slug lowercase/hyphen unik, URL, sort_order, toggle aktif/featured, relasi klien, filter trashed/restore/force delete. `[existing]`
- `ContentSanitizer` diekstrak dari PostObserver; dipakai Post, mutator Service/Client/Project, dan `about_body` di `ManageHomeContent` (RichEditor). `HomeContentSeeder` 25 → 26 row. `[existing]`
- Route/index/detail + slug binding, menu publik + CTA beranda, sitemap dinamis; item nonaktif 404. View baru `services`, `clients`, `projects`, `about`, `faq`. `[existing]`
- Test baru Front/Admin/Seeder + update HomeContent/Sitemap: targeted dan full suite **95 tests / 464 assertions lulus** via Docker Compose; Pint, build, `git diff --check` lulus. Live Docker endpoints verified 200. Committed @ `ebd250d` dan di-push ke `origin/feat-cms-detail-pages`. `[existing]`

## 7. Catatan Fase Setup Memory Bank (2026-11-28)

- Investigasi project + pembuatan `memory-bank/` (6 file). Tanpa perubahan source/config/dependency/database; `Memory.md` dan `.gitignore` tidak disentuh; tidak ada commit/merge.
- Fase ini dipisahkan dari fase pengembangan TAHAP 1–3 agar riwayat tidak bercampur.

## 8. Sumber Informasi

- `Memory.md` (distilasi, ditandai `[unverified]` bila historis), heading status `Task/TASK2.MD`/`Task/TASK3.MD`.
- Verifikasi 2026-11-28: `php artisan test`, `route:list`, Boost schema, `composer show`, `git status/log`, grep source.

## 9. Finalisasi Validasi Blog & Optimasi Gambar (2026-12-27)

- `PostForm`: slug maksimal 70 karakter + regex lowercase/angka/hyphen; `featured_image_alt` `requiredWith('featured_image')`; `published_at` `requiredIf` untuk published/scheduled. Tidak ada migration/dependency baru. `[existing]`
- `ImageOptimizer`: target 300 KiB dengan kualitas WebP tertinggi yang muat; exact-size WebP oversize ikut dikompresi ulang tanpa mengubah dimensi. Best-effort: quality 0 yang masih oversize tetap mengembalikan output terkecil. `[existing]`
- Test baru `FilamentPostValidationTest` (5 test) + satu kasus optimizer; upload tests disesuaikan dengan alt valid. Semua test baru terbukti gagal sebelum implementasi lalu lulus setelahnya. `[existing]`
- Verifikasi: targeted 15/94; full suite **76 tests / 332 assertions lulus**; Pint lulus; `npm run build` sukses (`app-D8QK9Jgr.css` 26.92 kB); `git diff --check` bersih; CSS tanpa `prefers-color-scheme`. `[existing]`
- HTTP live pada fase sebelum runtime Docker belum terverifikasi: MariaDB `127.0.0.1:3307` connection refused dan `localhost:8000` tidak aktif; service/env tidak diubah. Verifikasi runtime Docker 2026-12-27 kemudian lulus dengan SQLite lokal (lihat §4). `[existing]`
- Status: 17 file fase ini dan penghapusan dark mode sudah committed @ `edc2ddf` serta tersedia di `origin/feat-blog`. Sinkronisasi status Memory Bank setelah audit Git sudah committed @ `9aaa8f2` dan di-merge ke `develop` via `3fc9a42`. `[existing]`

## 10. Docker Web Runtime (2026-12-27)

- `.dockerignore` ditambahkan untuk mengecualikan secret/env lokal, `.git`, `vendor`, `node_modules`, artefak build/Filament host, log/cache, upload storage, dan SQLite lokal. Image inspection memastikan secret/artefak host tidak terbawa; asset Vite/Filament dan vendor hasil build tersedia.
- `Dockerfile` menjadi multi-stage (Composer vendor untuk Tailwind, Node 24 build Vite, final PHP 8.4 dengan GD/EXIF/intl/zip/SQLite). `docker-entrypoint.sh` membuat `.env` + APP key, menjalankan migration/seeder SQLite saat `RUN_MIGRATIONS=true`, dan storage link.
- `docker-compose.yml`: service `app` di port 8000 dengan named volume DB (`/var/lib/app/database.sqlite`) dan storage upload; service `test` berprofile `testing` memakai SQLite in-memory agar test tidak menyentuh DB web.
- Verifikasi 2026-12-27: container aktif; `/`, `/services`, `/clients`, `/projects`, `/about`, `/faq`, `/blog`, `/admin/cms/login`, `/sitemap.xml`, `/feed` → 200, `/login` → 302, asset Vite → 200; DB berisi 26 `home_contents`, 3 service, 3 client, 3 project, 5 FAQ, 3 kategori, 6 post, 2 user/1 admin. `docker compose run --rm test` → **95 tests / 464 assertions lulus** dan DB web tidak berubah. `[existing]`
