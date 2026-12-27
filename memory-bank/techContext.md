# Tech Context — Company Profile

> Terakhir diperbarui: 2026-12-27. Legenda status: lihat `projectbrief.md`.

## 1. Runtime & Dependency PHP [existing] (diverifikasi `composer show --direct` 2026-11-28)

| Paket | Versi terpasang | Catatan |
|---|---|---|
| php | ^8.3 (runtime 8.4) | runtime PHP 8.4 per `AGENTS.md` |
| laravel/framework | v13.42.0 | |
| filament/filament | v4.16.3 | panel admin `cms` |
| livewire/livewire | v3.8.11 | dipakai Filament |
| livewire/volt | v1.11.2 | terpasang; **tidak ada komponen Volt** di app |
| laravel/breeze | v2.4.2 | **tidak terpakai** (route/view dihapus); penghapusan `[pending-decision]` |
| ralphjsmit/laravel-seo | 1.8.3 | meta/OG/Twitter/JSON-LD |
| spatie/laravel-feed | 4.5.0 | RSS `/feed` |
| spatie/laravel-sitemap | 8.2.0 | terpasang; `sitemap.xml` saat ini dibuat statis via `SitemapController` |
| symfony/html-sanitizer | v7.4.23 | sanitasi konten post |

Dev: `phpunit/phpunit` 12.5.44, `laravel/pint` 1.32.3, `laravel/boost` v2.10.4, `laravel/pail` 1.3.0, `laravel/pao` 1.1.5, `fakerphp/faker`, `mockery/mockery`, `nunomaduro/collision`.

Catatan versi `[unverified]` (historis): `symfony/html-sanitizer` dipin `^7.4` agar senada dengan stack Symfony framework; transitive `symfony/dom-crawler v8.1.10` (dari `spatie/crawler`) berdiri sendiri.

## 2. Frontend & Build [existing]

- `vite.config.js`: `laravel-vite-plugin`, input `resources/css/app.css` + `resources/js/app.js`, `refresh: true`.
- CSS: **Tailwind via PostCSS** (`postcss.config.js`: `tailwindcss` + `autoprefixer`) dengan `tailwind.config.js` (gaya Tailwind 3) — `darkMode: 'class'` sejak 2026-11-29 (publik light-only; detail di `systemPatterns.md` §5). `package.json` juga mencantumkan `@tailwindcss/vite ^4.0.0`, tetapi plugin itu **tidak direferensikan** di `vite.config.js` — build berjalan lewat PostCSS. (Dua paket Tailwind di devDependencies = fakta repo; pembersihannya bisa diajukan sebagai `[pending-decision]` bila dianggap perlu.)
- Script npm: `build` = `vite build`; `dev` = `vite`. Output: `public/build/` (+ manifest).
- Font eksternal: **fonts.bunny.net** — Figtree 400/500/600/700 via `components/font-links.blade.php` (satu-satunya lokasi tag font). Tidak ada `fonts.googleapis.com` di komponen tersebut. `[existing]` (diverifikasi 2026-11-28)
- Aset Filament (`public/css|fonts|js/filament`) di-gitignore; `composer.json` `post-autoload-dump` menjalankan `filament:upgrade` → **deploy wajib** menjalankannya. `[existing]` untuk isi `composer.json`/`.gitignore`; konsekuensi deploy: `[assumption]` (inferensi dari konfigurasi, tidak diuji di sesi ini).

## 3. Database [existing]

- MariaDB lokal (Homebrew service), port non-default **3307** (MySQL lama tetap di `3306`), database `company_profile`, `DB_CONNECTION=mariadb`. Kredensial ada di `.env` — **tidak dicatat di file ini**. Port/db name: `[unverified]` (historis, `Memory.md`); koneksi dev aktif: `[existing]` (terbukti saat Boost membaca schema 2026-11-28).
- Jangan arahkan Laravel kembali ke port `3306` selama MySQL lama aktif. `[unverified]` (historis)
- Tabel (schema summary, 2026-11-28): framework — `users` (+`is_admin`), `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens`, `migrations`; aplikasi — `home_contents`, `categories`, `posts`, `post_slug_redirects`, `seo`.
- Data seeder dev `[unverified]` (historis): 2 user (1 admin), 3 kategori, 6 post (4 published), 16 row `home_contents`; idempotent saat re-run. `DatabaseSeeder` membuat akun dummy — **ganti sebelum staging/production; kredensial tidak dicatat di sini**.

## 4. Testing [existing]

- PHPUnit 12.5 (bukan Pest); jalankan `php artisan test --compact` atau `vendor/bin/phpunit`.
- `phpunit.xml`: `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, session/cache/mail/queue `array`, `BCRYPT_ROUNDS=4` — test **tidak menyentuh MariaDB dev**. `[existing]` (diverifikasi 2026-11-28)
- Trait `LazilyRefreshDatabase` untuk test seeder. `[unverified]` (historis)
- Verifikasi runtime 2026-12-27: **80 tests / 353 assertions lulus** via Docker Compose (PHP 8.4, SQLite in-memory); targeted `FilamentHomeContentTest` + `HomeControllerTest` + `HomeContentSeederTest` 19/104 lulus; `npm run build` sukses (`app-D8QK9Jgr.css` 26.92 kB, `app-BvRk9kiK.js` 0.00 kB). Verifikasi HTTP live sebelumnya juga berhasil untuk beranda, blog, detail artikel, sitemap, RSS, dan login Filament; aset Vite 200. Ini bukan visual browser E2E dan upload admin interaktif belum diuji. Snapshot historis: 76/332 (`edc2ddf`), 70/291 (2026-11-29), 68/279 (2026-11-28).

## 5. Perintah & Tooling [existing]

- Docker dev/web: `docker compose up -d --build` → `http://localhost:8000`; `docker compose logs -f app`; `docker compose down` (named volume aman); data DB/uploads ada di volume `app-data`/`storage-data`.
- Docker test terisolasi: `docker compose run --rm test` (SQLite in-memory, tidak menyentuh DB web). Full suite terakhir 80/353 lulus.
- `php artisan blog:optimize-images [--dry-run]` — konversi file gambar lama ke WebP fixed-size.
- `php artisan filament:upgrade` — wajib saat deploy (aset Filament tidak di-commit).
- `php artisan storage:link` — symlink `public/storage` → `storage/app/public` (dibutuhkan gambar post; sudah dibuat di entrypoint/image).
- `vendor/bin/pint --dirty --format agent` — format PHP setelah edit.
- Dev host: `composer run dev` / `npm run dev`; produksi: `npm run build`.

## 6. Konfigurasi Kustom [existing]

- `config/seo.php` — site name, suffix judul, fallback description/author, canonical, URL sitemap (package `ralphjsmit/laravel-seo`). File ada: `[existing]`; nilai isi: `[unverified]` (historis).
- `config/feed.php` — feed `/feed`, bahasa `id-ID`, view `feed::rss`. File ada: `[existing]`; nilai isi: `[unverified]` (historis).
- `config/filesystems.php` — disk `public` `'url' => '/storage'` (relatif, same-origin; memperbaiki preview FilePond Filament). `[existing]` (diverifikasi 2026-11-28)

## 7. Git & Environment Agent [existing] (status Git diaudit 2026-12-27)

- Branch aktif: `feat-cms-home-content-video` @ `691685e`, sama dengan lokal `develop`; `develop` 16 commit di depan `origin/develop` menurut ref lokal. `feat-blog` @ `9aaa8f2` sudah di-merge ke `develop` lewat `3fc9a42`, lalu dokumentasi Memory Bank masuk `9aaa8f2` dan konfigurasi Docker (`Dockerfile`, `docker-compose.yml`) masuk `691685e`.
- `origin/feat-blog` = `edc2ddf`; `origin/develop` belum memuat rangkaian lokal terbaru. Working tree saat ini memuat implementasi Fase A STEP 3, setup Docker web runtime (`.dockerignore`, entrypoint, Dockerfile/Compose), dan pembaruan Memory Bank yang belum di-commit.
- Environment verifikasi: Docker Compose service `app` (PHP 8.4 Alpine, GD/EXIF/intl/zip/SQLite, asset Vite multi-stage, SQLite named volume) berjalan di `http://localhost:8000`; service `test` berprofile `testing` menjalankan full suite dengan SQLite in-memory. Node 24.15.0 + npm 11.12.1 tersedia di host.
- Remote `origin`: GitHub `badromeoo/company-profile-primakaruniakreasi`.
- Konvensi commit branch ini: `feat(blog): …`, `fix(blog): …`, `refactor(admin): …`.
- File tooling agent: `AGENTS.md`/`CLAUDE.md` (isi guidelines identik), `.mcp.json`, `boost.json`, `opencode.json`, `.ai/rules/` (8 rule path-scoped), `.clinerules/`, `memory-bank/` — tiga direktori terakhir masuk repository via commit `chore(docs)` (2026-11-29).

## 8. Sumber Informasi

- `composer show --direct`, `composer.json`, `package.json`, `vite.config.js`, `postcss.config.js`, `phpunit.xml`, `config/filesystems.php`, `font-links.blade.php` (2026-11-28).
- Laravel Boost `database-schema` (2026-11-28).
- `Memory.md` (klaim `[unverified]` bila tidak diverifikasi ulang).
