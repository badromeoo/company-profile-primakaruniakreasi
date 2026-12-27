---
paths:
  - 'app/Filament/**'
---

# Filament

## Validasi Filament mengikuti pola Filament
Gunakan API Filament v4 yang dipakai project: schema via `form(Schema)`/`content(Schema)`, komponen `TextInput`/`Textarea`/`RichEditor`/`FileUpload`/`DateTimePicker` dengan rule deklaratif (`maxLength`, `unique(ignoreRecord: true)`, dsb.).
Validasi lewat rule komponen form — jangan request validation manual di dalam resource/page.
Feedback sukses via `Notification::make()->success()->send()`.
