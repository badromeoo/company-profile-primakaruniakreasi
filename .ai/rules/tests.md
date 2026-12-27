---
paths:
  - 'tests/**'
---

# Tests

## Testing PHPUnit dengan struktur test project ini
PHPUnit (bukan Pest). Test feature dikelompokkan per area: `tests/Feature/Admin/*`, `tests/Feature/Blog/*`, `tests/Feature/Front/*`, plus `HomeContentSeederTest`.
Suite berjalan di SQLite `:memory:` via `phpunit.xml` (tidak menyentuh MariaDB dev). Pola mayoritas: trait `RefreshDatabase` (diverifikasi 2026-11-28: 15 dari 16 test class); `LazilyRefreshDatabase` hanya bila test memang membutuhkannya (saat ini hanya `HomeContentSeederTest`).
Gunakan factory + state existing (`UserFactory::admin()`, `PostFactory::published()`/`scheduled()`); tambahkan test regresi untuk bug yang diperbaiki.
