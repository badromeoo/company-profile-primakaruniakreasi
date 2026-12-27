---
paths:
  - 'app/**'
---

# App

## Ikuti arsitektur Laravel yang ada, hindari abstraksi berlebihan
Arsitektur saat ini: Laravel Blade monolith + satu panel Filament `cms` (`/admin/cms`) sebagai satu-satunya permukaan admin/auth; saat ini belum ada layer API kustom maupun komponen Livewire/Volt custom (`livewire/volt` terpasang tapi belum terpakai).
Reuse namespace yang ada: `app/Support/*` untuk helper, `Observers` untuk perilaku model, `Policies` untuk otorisasi resource, `Enums` untuk enum.
Hindari abstraksi baru (service/repository/interface) tanpa kebutuhan nyata; Livewire/Volt boleh dipakai bila fitur memang membutuhkannya, mengikuti pola project.

## Komentar PHP berbahasa Inggris dan UI Filament berbahasa Indonesia
Komentar kode PHP ditulis dalam Bahasa Inggris.
Label dan notification Filament yang baru ditulis dalam Bahasa Indonesia.
Sebagian string UI Filament existing masih Inggris dan dikunci test (mis. notifikasi `ManageHomeContent`); lokalise string baru saja — jangan mass-rename tanpa persetujuan.
