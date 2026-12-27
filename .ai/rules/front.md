---
paths:
  - 'app/Http/Controllers/Front/**'
---

# Front

## Controller publik memakai namespace Front
Controller halaman publik berada di `App\Http\Controllers\Front`: `HomeController` invokable untuk `/`; `BlogController` dan `SitemapController` method-per-halaman yang mengembalikan `View`.
Guard publik memakai route model binding + `abort_unless()` (mis. `$post->isPublished()`), dan `seoData` dikirim dari controller ke view.
Jangan membuat controller admin baru di luar pola Filament tanpa kebutuhan teknis yang jelas dan persetujuan perubahan arsitektur.
