# Active Context — Company Profile

> Terakhir diperbarui: **2026-12-27** (Fase B detail pages + CMS relasional selesai dan terverifikasi; branch `feat-cms-detail-pages`).
> Legenda status: lihat `projectbrief.md`.

## Fase Aktif — Fase B Detail Pages & CMS Relasional (2026-12-27) [existing]

- Branch `feat-cms-detail-pages` dibuat dari `3b128a3`; seluruh perubahan fase ini sudah **committed @ `ebd250d` dan di-push** ke `origin/feat-cms-detail-pages`.
- Migration/model/factory/seeder additive baru: `services`, `clients`, `projects` (FK `client_id` nullable `nullOnDelete`), `faqs`. Semua model memakai `#[Fillable]`, `casts()`, soft delete; Service/Client/Project memakai `HasSEO` dan `scopeActive()`.
- `HomeContentSeeder` menambah `about_body` (group `about`) sehingga total **26 row**; `ManageHomeContent` menampilkan `about_body` sebagai `RichEditor`. Sanitasi HTML dipusatkan di `App\Support\ContentSanitizer` dan dipakai oleh `PostObserver`, mutator konten Service/Client/Project, serta penyimpanan `about_body`.
- Filament resource baru di group Content: `ServiceResource` (Layanan), `ClientResource` (Klien), `ProjectResource` (Proyek), `FaqResource` (FAQ). Form tervalidasi (slug lowercase/hyphen unik, URL, sort_order, toggle aktif/featured, relasi klien), tabel search/filter soft delete/restore/force delete.
- Route publik baru (slug binding): `services.index/show`, `clients.index/show` (menampilkan proyek terkait), `projects.index/show`, `about`, `faq.index`. Item nonaktif → 404. Menu publik dan seluruh CTA “Selengkapnya” beranda diarahkan ke halaman khusus; section Services beranda memakai Service aktif dengan fallback key `service_*`; sitemap mencakup halaman/record aktif.
- Test baru `DetailPagesFrontTest`, `DetailPagesAdminTest`, `DetailPagesSeederTest` + update test HomeContent/sitemap: full suite via `docker compose run --rm test` **95 tests / 464 assertions lulus**. `npm run build` sukses (`app-By3XinQg.css`, 28.02 kB); Pint dan `git diff --check` lulus.
- Runtime Docker sudah di-rebuild: migration + seeder baru berjalan pada volume SQLite; `/`, `/services`, `/services/web-development`, `/clients`, `/clients/nusantara-sehat`, `/projects`, `/projects/portal-layanan-nusantara-sehat`, `/about`, `/faq` → **200**; slug tak dikenal → 404. Database: 26 home content, 3 service, 3 client, 3 project, 5 FAQ. Container `app` dibiarkan aktif.
- Belum dikerjakan: Fase C Navigation CMS, Fase A STEP 4 preview admin opsional, visual browser E2E/upload admin interaktif/MariaDB live.

## Fase Sebelumnya — Fase A STEP 3: CMS Hero Video ID (2026-12-27) [existing]

- `HomeContentSeeder` menambah row additive `hero_video_id = zuEcnUWsWg0` pada group `hero`; total seeder 24 → **25 row**. Re-run tetap `firstOrCreate` sehingga tidak menimpa nilai yang diedit admin. Tidak ada migration baru karena `home_contents` key-value.
- `ManageHomeContent` memberi field `hero_video_id` label baru `ID Video YouTube` (Bahasa Indonesia), `TextInput`, `maxLength(11)`, regex `/^[A-Za-z0-9_-]{11}$/`, pesan validasi khusus, dan helper text bahwa field kosong memakai video default. Field lain mempertahankan perilaku lama.
- `home.blade.php` membaca `hero_video_id` dari map `home_contents`; nilai kosong/absen fallback ke `zuEcnUWsWg0`. Embed `youtube-nocookie.com` dan tautan tonton memakai ID dinamis tanpa perubahan layout. TODO video dihapus.
- Test: row seeder + total 25, update valid via Filament, penolakan ID invalid tanpa mengubah DB, pengosongan field, serta render ID kustom dan fallback video default di beranda.
- Verifikasi: targeted `FilamentHomeContentTest` + `HomeControllerTest` + `HomeContentSeederTest` **19 tests / 104 assertions lulus**; full suite via `docker compose run --rm app php artisan test --compact` **80 tests / 353 assertions lulus**; Pint `--dirty` lulus; `npm run build` sukses (`app-D8QK9Jgr.css`, 26.92 kB). `git diff --check` bersih.
- Belum dikerjakan: STEP 4 preview admin (opsional), Fase B/C CMS expanded, halaman detail. Perubahan STEP 3 + Docker runtime sudah **committed @ `3bb66cf`** dan di-push ke `origin/feat-cms-home-content-video`; working tree bersih setelah sinkronisasi dokumen ini.

## Docker Web Runtime (2026-12-27) [existing]

- `.dockerignore` mengecualikan `.git`, `.env*` (kecuali `.env.example`), `vendor`, `node_modules`, aset build/Filament host, log/cache, upload storage, dan file SQLite lokal. Inspeksi image mengonfirmasi `.env`, `.git`, `node_modules`, dan database lokal tidak ikut; asset Vite/Filament dan `vendor/autoload.php` tersedia.
- `Dockerfile` multi-stage: Composer vendor untuk scanning Tailwind, stage Node 24 membangun asset Vite, final PHP 8.4 dengan extension termasuk GD/EXIF/intl/zip/SQLite, lalu Composer install penuh. Entrypoint membuat `.env`/APP_KEY, menjalankan migration + seeder SQLite, dan storage link bila `RUN_MIGRATIONS=true`; serve memakai `--no-reload` agar environment Compose tidak diganti isi `.env`.
- `docker-compose.yml`: service `app` memetakan port `8000`, database SQLite persisten di named volume `app-data` (`/var/lib/app/database.sqlite`), upload persisten di `storage-data`. Service `test` berprofile `testing` memakai SQLite `:memory:` sehingga test tidak menyentuh database web.
- Verifikasi runtime terbaru (setelah Fase B): container `app` aktif; `/`, `/services`, `/services/web-development`, `/clients`, `/clients/nusantara-sehat`, `/projects`, `/projects/portal-layanan-nusantara-sehat`, `/about`, `/faq`, `/blog`, `/admin/cms/login`, `/sitemap.xml`, `/feed` → 200; `/login` → 302; asset Vite → 200. Database berisi 26 `home_contents`, 3 service, 3 client, 3 project, 5 FAQ, 3 kategori, 6 post, 2 user (1 admin). `docker compose run --rm test` → **95 tests / 464 assertions lulus** dan jumlah row database web tidak berubah.
- Akses lokal: `http://localhost:8000` dan panel `http://localhost:8000/admin/cms/login`. Container dibiarkan aktif untuk pengecekan pengguna.

## Fase Sebelumnya — Finalisasi Validasi Blog & Optimasi Gambar (2026-12-27)

- Implementasi `[existing]`: `PostForm` membatasi slug 70 karakter + format lowercase/angka/hyphen via regex, mewajibkan `featured_image_alt` bila featured image terisi (`requiredWith`), dan mewajibkan `published_at` untuk status published/scheduled (`requiredIf`). Tidak ada migration/dependency baru.
- `ImageOptimizer` `[existing]`: target 300 KiB dengan kualitas WebP tertinggi yang muat (binary search 0–82); WebP yang sudah exact-size hanya dilewati bila juga ≤300 KiB, sedangkan yang oversize dikompresi ulang tanpa mengubah dimensi. Bila gambar sangat kompleks tetap >300 KiB pada quality 0, output terkecil dikembalikan — target bersifat best-effort, bukan jaminan matematis.
- Test `[existing]`: `FilamentPostValidationTest` baru (5 test termasuk provider published/scheduled) mengunci error validasi + database tidak berubah; upload tests menyertakan alt valid; `PostImageOptimizationTest` menambah kasus WebP exact-size oversize.
- Verifikasi historis sebelum commit `[existing]`: red→green test terbukti; targeted 15/94 lulus; full suite **76 tests / 332 assertions lulus**; Pint lulus; `npm run build` sukses (`app-D8QK9Jgr.css`, 26.92 kB); `git diff --check` bersih; bundle tanpa `prefers-color-scheme` (sisa `.dark` vendor pagination inert).
- Batasan verifikasi historis: HTTP live tidak dapat dijalankan — MariaDB `127.0.0.1:3307` connection refused dan `localhost:8000` tidak aktif. Tidak ada perubahan service/env. Feature test admin/auth menjadi verifikasi pengganti saat itu, bukan klaim browser/live.
- Status Git: seluruh 17 file fase ini + penghapusan dark mode sudah **committed @ `edc2ddf` dan tersedia di `origin/feat-blog`**. Snapshot audit sebelum sinkronisasi dokumentasi menunjukkan working tree bersih; pembaruan Memory Bank ini menjadi perubahan dokumentasi terpisah.

## Verifikasi Runtime Sebelum STEP 3 (2026-12-27) [existing]

- Environment disiapkan tanpa mengubah source/lockfile: Node 24.15.0 + npm 11.12.1; PHP 8.4.29 melalui image Docker lokal dengan GD, EXIF, intl, zip, dan SQLite; Composer 2.11.4. `npm ci` dan `composer install` berhasil sesuai lockfile.
- Baseline STEP 3 — `php artisan test --compact`: **76 tests / 332 assertions lulus** (SQLite in-memory). `npm run build`: sukses — `app-BVIGs89_.css` 22.84 kB dan `app-BvRk9kiK.js` 0.00 kB. Verifikasi terbaru setelah STEP 3 ada di bagian Fase Aktif.
- HTTP live memakai SQLite lokal + session/cache array melalui `artisan serve --no-reload`: `/`, `/blog`, `/sitemap.xml`, `/feed`, `/admin/cms/login` → **200**; `/login` → **302**. Satu detail artikel → **200** dengan JSON-LD `BlogPosting`; CSS/JS hasil build → **200**.
- Pemeriksaan isi berhasil untuk brand, embed YouTube, marker sitemap/RSS, dan link artikel. Ini verifikasi HTTP, **bukan visual browser E2E**; upload admin interaktif tidak diuji. Server sementara sudah dihentikan.
- File environment/runtime (`.env`, `vendor/`, `node_modules`, build, SQLite, asset Filament) tetap ignored; tidak ada perubahan `composer.json`, `composer.lock`, `package.json`, atau `package-lock.json`.

## Fase Sebelumnya — Penghapusan Dark Mode Public Website (2026-11-29)

Keputusan pengguna: hapus dark mode public website agar light-only konsisten; scope publik saja, panel Filament tidak disentuh (0 `dark:` di `resources/views/filament`; Filament memakai asset build sendiri).

- Implementasi `[existing]`: `tailwind.config.js` menetapkan `darkMode: 'class'` (sebelumnya default `media`) — tanpa mekanisme `.dark` di `<html>` (`app.js` kosong, tanpa toggle/persistence) sehingga variant `dark:` inert; seluruh utilitas `dark:*` dihapus dari 6 view publik (`home`, `blog/index`, `blog/category`, `blog/show`, `post-card`, `public-layout`); vendor pagination Laravel/Livewire tidak disentuh — sisa `dark:`-nya inert namun tetap ter-generate di bundle.
- Test `[existing]`: assertion breadcrumb `BlogControllerTest::test_category_page_shows_home_blog_category_breadcrumb` (satu-satunya literal `dark:` di `tests/`) disesuaikan ke markup light-only. Pelajaran proses: scan inventaris awal melewatkan literal `dark:` di tests (pola grep tidak memasukkannya) — tertangkap oleh gate test suite (69/70), bukan oleh scan.
- Verifikasi `[existing]`: token multiset proof 6/6 (tidak ada token non-dark berubah); `npm run build` sukses — bundle CSS tanpa `prefers-color-scheme`; suite **70 tests / 291 assertions lulus**; pint lulus; visual verification manual **oleh pengguna** lulus.
- Status: sudah disertakan dalam commit `edc2ddf` dan tersedia di `origin/feat-blog`.

## Fase A — Home Content Management (dimulai 2026-11-29)

Execution plan Fase A 4 STEP sudah direview pengguna; STEP dieksekusi satu per satu atas persetujuan. Ruang lingkup disetujui: Fase A saja — seeder additive, 8 key section summary, `hero_video_id` (TextInput + validasi), preview admin (opsional). Di luar scope: Fase B (tabel relational Clients/Projects/FAQ), Fase C (Navigation CMS), terjemahan konten dummy existing (task editorial terpisah), halaman detail (tetap anchor), navigasi tetap statis.

- **STEP 1 selesai (2026-11-29)**: `HomeContentSeeder` `updateOrCreate` → `firstOrCreate` (additive — re-run seeder tidak menimpa konten hasil edit admin; trade-off: perbaikan teks dummy di kode seeder hanya berlaku untuk instalasi fresh). Test regresi baru `test_reseeding_does_not_overwrite_admin_edited_content` (content_value + group dipertahankan). Verifikasi: `HomeContentSeederTest` 3 test / 8 assertions lulus; full suite **69 tests / 281 assertions lulus**; `vendor/bin/pint --dirty --format agent` lulus; git diff 2 file (+27/−1). Status: **committed @ `2aa3e26`** (bersama STEP 2, 2026-11-29). `[existing]`
- **STEP 2 selesai (2026-11-29)**: 8 key section summary masuk `HomeContentSeeder` dengan nilai dummy = fallback existing `home.blade.php` — `clients_title`/`clients_text` (group `clients`), `projects_title`/`projects_text` (`projects`), `blog_title`/`blog_text` (`blog`), `faq_title`/`faq_text` (`faq`). Keputusan pengguna: `blog_title` = `Blog` — dampak diterima: `BlogController::index` ikut membaca key ini sehingga judul blog index (H1 + meta title) berubah "Blog & Insight" → "Blog". Total seeder 16 → 24 row. Test: 4 count assertion 16 → 24 (3 di `HomeContentSeederTest`, 1 di `FilamentHomeContentTest`) + test baru `test_section_summary_rows_are_seeded_with_public_fallback_values` (mengunci 8 mapping key → group → nilai persis); test idempotensi STEP 1 dipertahankan tanpa pelemahan. Batasan pengguna: tanpa seeding MariaDB dev (tetap 16 row di dev), tanpa commit, tanpa scope STEP 3–4. Verifikasi: `HomeContentSeederTest` 4 test / 18 assertions; `FilamentHomeContentTest` 6/30; `HomeControllerTest` 5/35; full suite **70 tests / 291 assertions lulus**; `vendor/bin/pint --dirty --format agent` lulus. Status: **committed @ `2aa3e26`** (2026-11-29). `[existing]`
- **STEP 3 selesai (2026-12-27)**: `hero_video_id` end-to-end — seeder additive (total 25 row saat fase tersebut), TextInput tervalidasi di `ManageHomeContent`, rendering dinamis + fallback di beranda, test regresi; full suite **80 tests / 353 assertions lulus**; kemudian committed @ `3bb66cf`. `[existing]`
- **STEP 4 preview admin**: belum diimplementasikan (opsional). `[planned]`

## 1. Fase Sebelumnya — Setup Cline & Memory Bank (2026-11-28) [existing]

Pekerjaan fase ini:
- Investigasi kondisi project (source code, route, schema, dependency, git, test).
- Pembuatan `memory-bank/` berisi 6 file: `projectbrief.md`, `productContext.md`, `activeContext.md`, `systemPatterns.md`, `techContext.md`, `progress.md`.
- **Tidak mengubah** source code, config, dependency, database, `.gitignore`, `Memory.md`, atau dokumentasi existing; tidak ada commit/merge.

Verifikasi yang dijalankan fase ini — **snapshot 2026-11-28**, bukan klaim berkelanjutan:
- `php artisan test --compact` → **68 tests / 279 assertions, semua lulus** pada `feat-blog` @ `0d48c10`. Nilai ini adalah **hasil verifikasi tanggal 2026-11-28**; suite dapat berubah pada commit berikutnya.
- `php artisan route:list --except-vendor` → 15 route (home, sitemap, feeds.main, 4 `blog.*`, 6 resource Filament, `manage-home-content`, redirect `login`/`dashboard`).
- Schema MariaDB dibaca via Laravel Boost (koneksi dev aktif).
- `composer show --direct` → versi dependency (detail di `techContext.md`).
- Git: branch & remote dicek langsung (bagian 3).

## 2. Fase Sebelumnya — Pengembangan TAHAP 1–3 (pra Memory Bank)

Ringkasan; detail di `progress.md` dan `Memory.md`:
- TAHAP 1 (home contents) dan TAHAP 2 (branding/UX publik): selesai. `[existing]` (didukung heading status di `Task/TASK2.MD`; narasi `Memory.md`)
- TAHAP 3 (Blog + SEO): STEP 0–6 selesai di branch `feat-blog`; konsolidasi admin ke Filament = commit `0d48c10`. `[existing]`
- **Fakta yang bertentangan dengan `Memory.md`**: `Memory.md` (per 2026-11-25) menulis branch "belum di-push". Kondisi per 2026-11-28: `origin/feat-blog` sudah ada dan **sinkron** dengan lokal (`0d48c10`; `git rev-list --left-right --count` = `0 0`). `[existing]` (diverifikasi 2026-11-28)

## 3. Status Git & Branch [existing] (diaudit 2026-12-27)

- Branch aktif: `feat-cms-detail-pages` @ `ebd250d`, sinkron dengan `origin/feat-cms-detail-pages`; dibuat dari `feat-cms-home-content-video` @ `3b128a3`.
- Branch `feat-cms-home-content-video` @ `3b128a3` sudah sinkron dengan `origin/feat-cms-home-content-video`; `develop` lokal tetap `691685e`.
- `feat-blog` @ `9aaa8f2` berisi pembaruan Memory Bank setelah audit; commit `3fc9a42` menutup merge TAHAP 3 ke `develop`.
- Commit `691685e` menambahkan Docker Compose awal; commit `3bb66cf` memuat STEP 3 hero video + runtime Docker multi-stage; `3b128a3` sinkronisasi dokumentasi.
- Working tree bersih setelah commit fitur `ebd250d` dan sinkronisasi Memory Bank ini. `.env`, `vendor/`, `node_modules`, build, SQLite, dan asset Filament tetap ignored.

## 4. Keputusan & Pekerjaan Terbuka

- `[existing]` **CMS expanded**: YouTube ID (STEP 3), Services, Clients, Projects, FAQ, About Us selesai pada Fase B.
- `[planned]` **CMS expanded Fase C** — Navigation CMS masih statis.
- `[planned]` Fase A STEP 4 preview admin (opsional).
- `[pending-decision]` `composer remove laravel/breeze` — paket terpasang, route/view sudah dihapus.
- `[pending-decision]` Panel/landing terpisah bila kelak ada user non-admin.
- `[existing]` Sort order tersedia pada Service/Client/Project/FAQ (menutup pending decision urutan).
- Belum terverifikasi: visual browser E2E, upload admin interaktif, MariaDB live.

## 5. Langkah Berikutnya yang Disarankan

1. Review dan commit implementasi Fase B detail pages + pembaruan Memory Bank pada `feat-cms-detail-pages`, lalu push branch.
2. Implementasikan Fase C Navigation CMS (menu publik dari database).
3. Implementasikan Fase A STEP 4 preview admin bila diperlukan (opsional).
4. Siapkan checklist production: ganti akun dummy, konfigurasi mail, `APP_URL`, build asset, migrasi/seed deployment.

## 6. Sumber Informasi

- Perintah verifikasi 2026-11-28: `php artisan test`, `route:list`, Boost schema, `composer show`, `git`.
- `Memory.md` bagian "Langkah Sesi Berikutnya" (distilasi).
- `Task/TASK3.MD` bagian F/I.
- Pernyataan pengguna 2026-11-28 (CMS expanded `[planned]`; 3 butir `[pending-decision]`).
