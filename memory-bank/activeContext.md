# Active Context — Company Profile

> Terakhir diperbarui: **2026-12-27** (status Git disinkronkan dan verifikasi runtime test/build/HTTP live selesai).
> Legenda status: lihat `projectbrief.md`.

## Fase Aktif — Finalisasi Validasi Blog & Optimasi Gambar (2026-12-27)

- Implementasi `[existing]`: `PostForm` membatasi slug 70 karakter + format lowercase/angka/hyphen via regex, mewajibkan `featured_image_alt` bila featured image terisi (`requiredWith`), dan mewajibkan `published_at` untuk status published/scheduled (`requiredIf`). Tidak ada migration/dependency baru.
- `ImageOptimizer` `[existing]`: target 300 KiB dengan kualitas WebP tertinggi yang muat (binary search 0–82); WebP yang sudah exact-size hanya dilewati bila juga ≤300 KiB, sedangkan yang oversize dikompresi ulang tanpa mengubah dimensi. Bila gambar sangat kompleks tetap >300 KiB pada quality 0, output terkecil dikembalikan — target bersifat best-effort, bukan jaminan matematis.
- Test `[existing]`: `FilamentPostValidationTest` baru (5 test termasuk provider published/scheduled) mengunci error validasi + database tidak berubah; upload tests menyertakan alt valid; `PostImageOptimizationTest` menambah kasus WebP exact-size oversize.
- Verifikasi historis sebelum commit `[existing]`: red→green test terbukti; targeted 15/94 lulus; full suite **76 tests / 332 assertions lulus**; Pint lulus; `npm run build` sukses (`app-D8QK9Jgr.css`, 26.92 kB); `git diff --check` bersih; bundle tanpa `prefers-color-scheme` (sisa `.dark` vendor pagination inert).
- Batasan verifikasi historis: HTTP live tidak dapat dijalankan — MariaDB `127.0.0.1:3307` connection refused dan `localhost:8000` tidak aktif. Tidak ada perubahan service/env. Feature test admin/auth menjadi verifikasi pengganti saat itu, bukan klaim browser/live.
- Status Git: seluruh 17 file fase ini + penghapusan dark mode sudah **committed @ `edc2ddf` dan tersedia di `origin/feat-blog`**. Snapshot audit sebelum sinkronisasi dokumentasi menunjukkan working tree bersih; pembaruan Memory Bank ini menjadi perubahan dokumentasi terpisah.

## Verifikasi Runtime Terkini (2026-12-27) [existing]

- Environment disiapkan tanpa mengubah source/lockfile: Node 24.15.0 + npm 11.12.1; PHP 8.4.29 melalui image Docker lokal dengan GD, EXIF, intl, zip, dan SQLite; Composer 2.11.4. `npm ci` dan `composer install` berhasil sesuai lockfile.
- `php artisan test --compact`: **76 tests / 332 assertions lulus** (SQLite in-memory). `npm run build`: sukses — `app-BVIGs89_.css` 22.84 kB dan `app-BvRk9kiK.js` 0.00 kB.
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
- **STEP 3–4**: belum diimplementasikan — `hero_video_id` end-to-end + validasi TextInput dan preview admin opsional. `[planned]`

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

## 3. Status Git & Branch [existing] (diaudit ulang 2026-12-27)

- Branch aktif: `feat-blog` @ `edc2ddf` — 13 commit di depan dan 0 commit di belakang `origin/develop` menurut ref lokal.
- `origin/feat-blog` = `edc2ddf` — **sinkron dengan lokal** (`0 ahead / 0 behind` menurut ref remote lokal).
- Commit `edc2ddf` memuat 17 file finalisasi light-only, validasi post, optimasi gambar, test, dan Memory Bank.
- Commit `2aa3e26` (`feat(cms): seed section summaries, make reseeding additive`) memuat Fase A STEP 1+2 (2026-11-29).
- Commit `1a11ec9` (`chore(docs): add AI rules, Cline workflow, and memory bank`) memuat 15 file dokumentasi (2026-11-29).
- Branch lokal yang tersedia: `feat-blog` dan `main`; `develop` tersedia sebagai `origin/develop`.
- Merge `feat-blog` → `develop` **belum dilakukan**. `[planned]` — setelah verifikasi dan konfirmasi pengguna (finalisasi TASK3 STEP 6).
- Snapshot audit sebelum sinkronisasi Memory Bank: working tree bersih. Perubahan sinkronisasi dokumentasi ini belum di-commit.

## 4. Keputusan & Pekerjaan Terbuka

- `[planned]` **CMS expanded** — Clients, Projects, FAQ, YouTube ID, Navigation (keputusan pengguna 2026-11-28). Perlu desain skema/resource sebelum implementasi; satu-satunya jejak repo adalah TODO `hero_video_id` di `home.blade.php`.
- `[planned]` Halaman detail Services / Our Clients / Projects / About Us / FAQ.
- `[planned]` Merge `feat-blog` → `develop` (`--no-ff`), menunggu konfirmasi pengguna setelah verifikasi selesai.
- `[pending-decision]` `composer remove laravel/breeze` — paket terpasang, route/view sudah dihapus.
- `[pending-decision]` Kolom `sort_order` untuk urutan kartu layanan (saat ini urut `id`).
- `[pending-decision]` Panel/landing terpisah bila kelak ada user non-admin.

## 5. Langkah Berikutnya yang Disarankan

1. Review dan commit sinkronisasi status Git serta hasil verifikasi runtime di Memory Bank.
2. Konfirmasi merge `feat-blog` → `develop` setelah verifikasi (menutup TASK3).
3. Kerjakan Fase A STEP 3–4: `hero_video_id` end-to-end + validasi dan preview admin opsional.
4. Diskusikan desain CMS expanded Fase B/C: skema Clients/Projects/FAQ dan model Navigation.
5. Susun halaman detail serta rencana TASK 4 bertahap mengikuti pola TASK1–3 (STEP per STEP + konfirmasi).

## 6. Sumber Informasi

- Perintah verifikasi 2026-11-28: `php artisan test`, `route:list`, Boost schema, `composer show`, `git`.
- `Memory.md` bagian "Langkah Sesi Berikutnya" (distilasi).
- `Task/TASK3.MD` bagian F/I.
- Pernyataan pengguna 2026-11-28 (CMS expanded `[planned]`; 3 butir `[pending-decision]`).
