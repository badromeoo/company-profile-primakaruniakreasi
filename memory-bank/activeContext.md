# Active Context — Company Profile

> Terakhir diperbarui: **2026-11-29** (Fase A STEP 1–2 committed @ `2aa3e26`).
> Legenda status: lihat `projectbrief.md`.

## Fase Aktif — Fase A: Home Content Management (dimulai 2026-11-29)

Execution plan Fase A 4 STEP sudah direview pengguna; STEP dieksekusi satu per satu atas persetujuan. Ruang lingkup disetujui: Fase A saja — seeder additive, 8 key section summary, `hero_video_id` (TextInput + validasi), preview admin (opsional). Di luar scope: Fase B (tabel relational Clients/Projects/FAQ), Fase C (Navigation CMS), terjemahan konten dummy existing (task editorial terpisah), halaman detail (tetap anchor), navigasi tetap statis.

- **STEP 1 selesai (2026-11-29)**: `HomeContentSeeder` `updateOrCreate` → `firstOrCreate` (additive — re-run seeder tidak menimpa konten hasil edit admin; trade-off: perbaikan teks dummy di kode seeder hanya berlaku untuk instalasi fresh). Test regresi baru `test_reseeding_does_not_overwrite_admin_edited_content` (content_value + group dipertahankan). Verifikasi: `HomeContentSeederTest` 3 test / 8 assertions lulus; full suite **69 tests / 281 assertions lulus**; `vendor/bin/pint --dirty --format agent` lulus; git diff 2 file (+27/−1). Status: **committed @ `2aa3e26`** (bersama STEP 2, 2026-11-29). `[existing]`
- **STEP 2 selesai (2026-11-29)**: 8 key section summary masuk `HomeContentSeeder` dengan nilai dummy = fallback existing `home.blade.php` — `clients_title`/`clients_text` (group `clients`), `projects_title`/`projects_text` (`projects`), `blog_title`/`blog_text` (`blog`), `faq_title`/`faq_text` (`faq`). Keputusan pengguna: `blog_title` = `Blog` — dampak diterima: `BlogController::index` ikut membaca key ini sehingga judul blog index (H1 + meta title) berubah "Blog & Insight" → "Blog". Total seeder 16 → 24 row. Test: 4 count assertion 16 → 24 (3 di `HomeContentSeederTest`, 1 di `FilamentHomeContentTest`) + test baru `test_section_summary_rows_are_seeded_with_public_fallback_values` (mengunci 8 mapping key → group → nilai persis); test idempotensi STEP 1 dipertahankan tanpa pelemahan. Batasan pengguna: tanpa seeding MariaDB dev (tetap 16 row di dev), tanpa commit, tanpa scope STEP 3–4. Verifikasi: `HomeContentSeederTest` 4 test / 18 assertions; `FilamentHomeContentTest` 6/30; `HomeControllerTest` 5/35; full suite **70 tests / 291 assertions lulus**; `vendor/bin/pint --dirty --format agent` lulus. Status: **committed @ `2aa3e26`** (2026-11-29). `[existing]`
- **STEP 3–4**: menunggu persetujuan pengguna. `[planned]`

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
- **Fakta yang bertentangan dengan `Memory.md`**: `Memory.md` (per 2026-11-25) menulis branch "belum di-push". Kondisi terkini: `origin/feat-blog` sudah ada dan **sinkron** dengan lokal (`0d48c10`; `git rev-list --left-right --count` = `0 0`). `[existing]` (diverifikasi 2026-11-28)

## 3. Status Git & Branch [existing] (diverifikasi 2026-11-28)

- Branch aktif: `feat-blog` — 11 commit di depan `origin/develop`.
- `origin/feat-blog` = `0d48c10`; lokal `feat-blog` = `2aa3e26` (1 commit di depan; push pending).
- Commit `2aa3e26` (`feat(cms): seed section summaries, make reseeding additive`) memuat Fase A STEP 1+2 (2026-11-29).
- Branch lain: `develop`, `main`, `origin/main`, `origin/develop`.
- Merge `feat-blog` → `develop` **belum dilakukan**. `[planned]` — menunggu konfirmasi pengguna (finalisasi TASK3 STEP 6).
- Working tree sebelum pembuatan Memory Bank: bersih, hanya `.clinerules/` untracked.

## 4. Keputusan & Pekerjaan Terbuka

- `[planned]` **CMS expanded** — Clients, Projects, FAQ, YouTube ID, Navigation (keputusan pengguna 2026-11-28). Perlu desain skema/resource sebelum implementasi; satu-satunya jejak repo adalah TODO `hero_video_id` di `home.blade.php`.
- `[planned]` Halaman detail Services / Our Clients / Projects / About Us / FAQ.
- `[planned]` Merge `feat-blog` → `develop` (`--no-ff`), menunggu konfirmasi.
- `[pending-decision]` `composer remove laravel/breeze` — paket terpasang, route/view sudah dihapus.
- `[pending-decision]` Kolom `sort_order` untuk urutan kartu layanan (saat ini urut `id`).
- `[pending-decision]` Panel/landing terpisah bila kelak ada user non-admin.

## 5. Langkah Berikutnya yang Disarankan

1. Commit 2: staging + commit 15 file dokumentasi (`.ai/`, `.clinerules/`, `memory-bank/`) sebagai `chore(docs)`; push `feat-blog` setelahnya (menunggu konfirmasi).
2. Konfirmasi merge `feat-blog` → `develop` (menutup TASK3).
3. Diskusi desain CMS expanded: skema data (Clients/Projects/FAQ), field YouTube ID (`hero_video_id`), model Navigation.
4. Susun rencana TASK 4 bertahap mengikuti pola TASK1–3 (STEP per STEP + konfirmasi).

## 6. Sumber Informasi

- Perintah verifikasi 2026-11-28: `php artisan test`, `route:list`, Boost schema, `composer show`, `git`.
- `Memory.md` bagian "Langkah Sesi Berikutnya" (distilasi).
- `Task/TASK3.MD` bagian F/I.
- Pernyataan pengguna 2026-11-28 (CMS expanded `[planned]`; 3 butir `[pending-decision]`).
