---
paths:
  - 'app/Models/**'
  - app/Models/User.php
---

# Models

## Model memakai PHP Attributes dan casts()
Model menyatakan allowlist mass-assignment via atribut PHP `#[Fillable([...])]` dan observer via `#[ObservedBy([...])]` (contoh: `HomeContent`, `Post`) — bukan properti `$fillable`.
Cast dideklarasikan di method `casts()` (enum `PostStatus`, `published_at` datetime, flag boolean) — bukan properti `$casts`.
Jangan mencampur kedua gaya dalam satu model.

## Otorisasi saat ini: is_admin + canAccessPanel()
Otorisasi panel saat ini: kolom `users.is_admin` + `User implements FilamentUser` dengan `canAccessPanel()` yang menuntut panel `cms` && `is_admin`; non-admin selalu 403 (fail-closed).
`/register` tidak tersedia; `/login` dan `/dashboard` hanya redirect ke panel.
Perubahan mekanisme authorization harus mengikuti desain dan keputusan akses yang telah disetujui. Jangan menghapus atau melewati pemeriksaan is_admin secara diam-diam.
