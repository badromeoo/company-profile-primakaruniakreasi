# Project Brief — Company Profile (PRIMA Karunia Kreasi)

> Terakhir diperbarui: 2026-11-29.
> Legenda status: `[existing]` = ada di source/repo dan/atau terverifikasi langsung · `[planned]` = target pengembangan, belum selesai · `[assumption]` = inferensi tanpa dasar eksplisit di repo · `[unverified]` = klaim historis (umumnya dari `Memory.md`) yang belum diverifikasi ulang · `[pending-decision]` = menunggu keputusan pengguna. Keterangan "(diverifikasi 2026-11-28)" menandai pemeriksaan langsung sesi ini.

## 1. Identitas

- Direktori: `company-profile`. Brand: **PRIMA Karunia Kreasi** (dari `APP_NAME`; tampil di `<title>` dan footer publik). `[existing]` (diverifikasi 2026-11-28 via `php artisan config:show app.name`)
- Jenis: **CMS Company Profile + Blog** — company profile dengan konten dinamis yang dikelola admin, plus blog dengan SEO organik. `[existing]`
- Rencana kerja per tahap: `Task/TASK.MD` (TAHAP 1), `Task/TASK2.MD` (TAHAP 2), `Task/TASK3.MD` (TAHAP 3). `[existing]`

## 2. Tujuan Project

1. Halaman company profile dinamis yang bisa dikelola admin (TAHAP 1). `[existing]`
2. Tampilan publik berkualitas: branding, background global, preloader, video, navbar, font & tipografi (TAHAP 2). `[existing]`
3. Blog dengan alur editorial di admin dan SEO organik lengkap (TAHAP 3). `[existing]` — STEP 0–6 selesai; merge `develop` masih `[planned]`.
4. **CMS expanded**: memperluas CMS untuk mengelola **Clients, Projects, FAQ, YouTube ID, dan Navigation**. Keputusan pengguna (2026-11-28), belum diimplementasikan. `[planned]`

## 3. Cakupan Existing (ringkas; detail di `productContext.md`)

- Beranda dinamis dari tabel `home_contents` (key–value per section, bisa diedit admin). `[existing]`
- Blog publik: index/show/category + preview draft via signed URL. `[existing]`
- Admin tunggal: panel Filament `cms` di `/admin/cms` — satu-satunya UI admin & auth. `[existing]`
- SEO organik: meta/OG/Twitter/canonical, JSON-LD, `sitemap.xml`, RSS `/feed`, redirect 301 slug lama. `[existing]`
- Test suite: 70 tests / 291 assertions lulus (verifikasi 2026-11-29, `feat-blog` @ `2aa3e26`); snapshot sebelumnya 68/279 (2026-11-28 @ `0d48c10`). `[existing]`

## 4. Target Pengembangan (Planned)

- **CMS expanded** (Clients, Projects, FAQ, YouTube ID, Navigation) — keputusan pengguna. Belum ada migration, model, seeder, atau Filament resource untuk area ini (dicek 2026-11-28). Catatan repo: `home.blade.php` memuat komentar TODO "pindahkan ID video ke `home_contents` (`hero_video_id`)" yang selaras dengan butir YouTube ID. `[planned]`
- Halaman detail Services / Our Clients / Projects / About Us / FAQ (saat ini anchor `#…` + komentar TODO `route()` di `home.blade.php`). `[planned]`
- Finalisasi TAHAP 3: merge `feat-blog` → `develop` (`--no-ff`), menunggu konfirmasi pengguna. `[planned]`

## 5. Di Luar Scope TAHAP 3 (catatan)

`Task/TASK3.MD` bagian H mengecualikan: tags, komentar, pencarian, multi-bahasa, pipeline resize gambar umum. `[existing]` — sebagian kebutuhan gambar kini tercakup `ImageOptimizer` (crop fixed-size saat upload).

## 6. Prinsip Kerja

- Bertahap per STEP; berhenti untuk konfirmasi pengguna di akhir setiap STEP. `[existing]`
- Test hijau + `vendor/bin/pint --dirty --format agent` sebelum STEP dianggap selesai. `[existing]`
- Dependency, schema database, dan konfigurasi tidak diubah tanpa persetujuan pengguna. `[existing]`
- Konten RichEditor wajib tersanitasi; jangan render `content` mentah. `[existing]`

## 7. Sumber Informasi

- `Task/TASK.MD`, `Task/TASK2.MD`, `Task/TASK3.MD` — rencana & keputusan per tahap.
- `Memory.md` — catatan historis (sumber sekunder; ditandai `[unverified]` bila tidak diverifikasi ulang).
- Investigasi langsung 2026-11-28: `composer show`, `route:list`, schema via Laravel Boost, `php artisan test`, `config:show`, `git log/status`, pembacaan source.
- Pernyataan pengguna 2026-11-28: scope CMS expanded dan label status.
