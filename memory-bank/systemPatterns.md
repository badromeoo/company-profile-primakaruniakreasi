# System Patterns — Company Profile

> Terakhir diperbarui: 2026-12-27. Legenda status: lihat `projectbrief.md`.
> Detail kode diverifikasi langsung dari source (2026-11-28) kecuali ditandai lain.

## 1. Arsitektur Besar [existing]

- Laravel monolith Blade + **panel Filament v4 tunggal** `cms` (`/admin/cms`) — satu-satunya UI admin & auth. Route/view Breeze dihapus (TAHAP 3 STEP 6); paket `laravel/breeze` masih terpasang (penghapusan `[pending-decision]`).
- Tidak ada API endpoint kustom dan tidak ada komponen Livewire/Volt custom; halaman publik memakai Blade + vanilla JS. Volt terpasang tapi tak terpakai.
- Panel (`AdminPanelProvider`): `->default()->id('cms')->path('admin/cms')->brandName('PRIMA CMS')`, `login()`, `passwordReset()`, `profile()`, `colors(['primary' => Color::Amber])`, discovery `app/Filament/{Resources,Pages,Widgets}`, render hook `STYLES_AFTER` → view `filament.blog-upload-styles`.

## 2. Otorisasi [existing]

- Gerbang tunggal: `users.is_admin` (boolean, default `false`) + `User implements FilamentUser` → `canAccessPanel()` = panel `cms` && `is_admin`. Non-admin yang login tetap 403 di seluruh panel.
- `/register` tidak ada (404); `/login` → redirect `/admin/cms/login`; `/dashboard` → redirect `/admin/cms` (route `login`/`dashboard` di `routes/web.php`).
- `App\Policies\CategoryPolicy` lengkap (7 method); `delete`/`forceDelete` ditolak bila kategori masih dipakai post (forceDelete ikut menghitung post trashed).

## 3. Pola Data [existing] (schema diverifikasi via Boost 2026-11-28)

- `home_contents`: `id`, `section_key` (unique), `content_value` (longText), `group`, timestamps. Model `HomeContent` memakai atribut PHP `#[Fillable(['section_key', 'content_value', 'group'])]` (gaya Laravel 13).
- `posts`: `slug` unique; `status` enum `draft|scheduled|published` default `draft`; `published_at` nullable + index; FK `author_id` (cascade) dan `category_id` (nullable, `nullOnDelete`); `is_featured`; `reading_time` unsignedSmallInteger default 0; field SEO (`meta_title`, `meta_description`, `og_image`, `canonical_url`, `noindex`); `softDeletes`; index gabungan `(status, published_at)`.
- `categories`: `name`, `slug`, `description`, field SEO, `softDeletes`.
- `post_slug_redirects`: `old_slug` unique + FK `post_id` (cascade).
- `seo`: tabel package `ralphjsmit/laravel-seo` (polymorphic `model_type`/`model_id`).
- `App\Enums\PostStatus`: `Draft`, `Scheduled`, `Published` (TitleCase) — dipakai di migration dan cast model.

## 4. Pola Aplikasi [existing] (source dibaca 2026-11-28)

- **`PostObserver`**:
  - `saving()`: sanitasi `content` (`symfony/html-sanitizer`) — `allowSafeElements()`, `withMaxInputLength(200_000)`, `allowRelativeLinks()`/`allowRelativeMedias()`, `allowAttribute('target', ['a'])`, `allowAttribute('loading', ['img'])`, `forceAttribute('a', 'rel', 'noopener noreferrer')`; lalu `reading_time = ceil(Str::wordCount(strip_tags($content)) / 200)`, `0` bila kosong. Konstanta: `WORDS_PER_MINUTE = 200`, `MAX_CONTENT_LENGTH = 200_000`.
  - `updating()`: bila `slug` dirty → `PostSlugRedirect::updateOrCreate(['old_slug' => lama], ['post_id' => ...])` (mendukung perubahan slug berulang).
- **`Post`**: `HasSEO`, `SoftDeletes`, `Feedable`; cast `status`→`PostStatus`, `published_at`→datetime, `is_featured`/`noindex`→boolean; default atribut `status = draft`; `#[Fillable]` 17 field; `scopePublished()` = status published + `published_at` tidak null + `<= now()`; `isPublished()`; relasi `author()` (FK `author_id`) dan `category()`; `getDynamicSEOData()` (meta/OG/canonical + JSON-LD `BlogPosting` + breadcrumbs `Home > Blog > [Kategori] > Judul`; `noindex` → `markAsNoindex()`); `toFeedItem()` + `getFeedItems()` (published, limit 20); helper `absoluteImageUrl()`.
- **`Front\BlogController`**: `index` (published, `paginate(9)` + `withQueryString`, kategori + `posts_count` published, fallback `blog_title`/`blog_text`), `show` (`abort_unless($post->isPublished(), 404)`, related maks 3), `category`, `preview` (`abort_unless($request->user()?->is_admin, 403)`, `markAsNoindex()`), helper `breadcrumbSchema()`.
- **Validasi post Filament**: slug wajib unik, maksimal 70 karakter, dan hanya huruf kecil/angka/hyphen via regex; `featured_image_alt` wajib bila featured image terisi (`requiredWith`); `published_at` wajib untuk status published/scheduled (`requiredIf`). Regression test memastikan input invalid tidak mengubah record. `[existing]` (2026-12-27)
- **Upload gambar**: konversi saat upload via `FileUpload::saveUploadedFileUsing()` → `ImageOptimizer::toWebpFixed()` — crop cover + resize exact: featured **1600×900**, og **1200×630**; WebP quality awal 82 dengan target **≤300 KiB** memakai kualitas tertinggi yang muat (binary search); exact-size WebP hanya dilewati jika juga ≤300 KiB. EXIF orientation (file lokal); alpha PNG/WebP; file asli dihapus; guard `MAX_PIXELS = 30_000_000`; file hilang/korup → `null` (dilewati). Bila quality 0 masih >300 KiB, output terkecil dikembalikan (best-effort). Keputusan UX editor crop & penghapusan validasi rasio ketat: `[unverified]` (historis, `Memory.md`).
- **`blog:optimize-images`** (`OptimizeBlogImages`, opsi `--dry-run`): konversi file lama dengan dimensi tetap.
- **`RedirectLegacyPostSlug`**: middleware 301 slug lama sebelum implicit binding. Perilaku runtime: `[unverified]` (historis); class ada: `[existing]`.
- **`SeoTitle::withoutSuffix()`**: cegah suffix brand ganda pada `meta_title`.
- **`ManageHomeContent`** (Filament Page, API v4 `form(Schema)`/`content(Schema)`): Section per `group` berjudul `Str::headline($group).' Section'`; `Textarea rows(3)` untuk key mengandung `text|subtitle|description`, sisanya `TextInput`; semua `maxLength(5000)`; label `Str::headline()`; `save()` = `array_intersect_key` terhadap `section_key` existing + `DB::transaction` + update `content_value` per key; notifikasi "Home page content saved successfully.".
- **Seeder idempotent + additive**: `HomeContentSeeder` (**24 row sejak Fase A STEP 2, 2026-11-29** — 16 inti + 8 section summary `clients_*`/`projects_*`/`blog_*`/`faq_*` dengan nilai dummy = fallback existing `home.blade.php`; `blog_title` = `Blog` sesuai keputusan pengguna, sehingga `BlogController::index` kini membaca key ini dan judul blog index berubah dari fallback kode "Blog & Insight" → "Blog"; `firstOrCreate` by `section_key` sejak Fase A STEP 1, 2026-11-29 — re-run hanya menambah row yang belum ada dan tidak menimpa konten hasil edit admin; sebelumnya `updateOrCreate`), `CategorySeeder` (by slug), `PostSeeder` (6 post: 4 published/1 scheduled/1 draft, by slug), `DatabaseSeeder` (`firstOrCreate` user + admin; tanpa `WithoutModelEvents` agar observer berjalan). Pola kode: `[existing]` (diverifikasi 2026-11-29).
- **Factory**: `PostFactory` (state `published()`/`scheduled()`), `CategoryFactory`, `UserFactory::admin()`; memakai `Model::unguard` sehingga `is_admin` tidak masuk `#[Fillable]`. `[unverified]` (historis).

## 5. Pola Frontend [existing]

- Komponen `x-public-layout` (props `title`, `description`, `noindex`, `seo`): head + tag SEO package, `<x-font-links />`, background global + scrim, preloader, header/navbar + panel mobile + JS, footer. Dipakai `home.blade.php`, `blog/index`, `blog/show`, `blog/category`.
- Menu publik statis `$publicMenu` di `public-layout.blade.php` (Services, Our Clients, Projects, Blog, About Us, FAQ); href anchor `#…` di beranda, `route('home').'#…'` di halaman lain; Blog selalu `route('blog.index')`. `[existing]` — CMS-managed Navigation: `[planned]`.
- Gaya visual: panel kaca (`rounded-3xl bg-white/20…45 backdrop-blur-sm ring-1`), scrim gradasi, jarak antar-panel via `gap`. **Light-only sejak 2026-11-29**: `tailwind.config.js` menetapkan `darkMode: 'class'` (sebelumnya default Tailwind 3 = `media`) dan seluruh utilitas `dark:*` dihapus dari view publik; tidak ada mekanisme yang menambah class `.dark` pada `<html>` (`app.js` kosong, tanpa toggle/persistence), sehingga sisa variant `dark:` di view pagination vendor (Laravel/Livewire, tetap di content path) **inert** — bundle CSS hasil build tidak memuat `@media (prefers-color-scheme)`. `[existing]` (diverifikasi 2026-11-29)
- Tipografi: token `theme.extend.fontSize` — `hero`, `h2`, `h3`, `lead`, `body`, `meta` di `tailwind.config.js`. `[existing]` untuk lokasi token; nilai detail: `[unverified]` (historis).
- Font: Figtree via **fonts.bunny.net** (`components/font-links.blade.php` — satu-satunya lokasi tag font; weight 400/500/600/700). `[existing]` (diverifikasi 2026-11-28)
- Interaksi vanilla JS (preloader, hamburger); tanpa Alpine di halaman publik (keputusan pengguna). `[existing]`
- Fix FilePond label idle: CSS scoped `.blog-media-upload` + `:has()` via render hook. `[unverified]` (historis)
- Komponen `post-card`: gambar dengan dimensi + `loading="lazy"` + alt fallback, kategori, `<time datetime>`, excerpt `line-clamp-3`, reading time. `[unverified]` (historis, detail atribut)
- Tailwind content deterministik: `./resources/views/**/*.blade.php` + view pagination vendor; `storage/framework/views` dilepas. `[unverified]` (historis)

## 6. Pola yang Sengaja Tidak Ada [existing]

- Tags/komentar/pencarian/multi-bahasa (di luar scope TASK 3).
- Kolom `sort_order` layanan — urutan kartu mengikuti `id`.
- Pipeline resize generik di luar fixed-size upload.
- Role/permission selain `is_admin`.

## 7. Sumber Informasi

- Source dibaca langsung 2026-11-28: `PostObserver`, `ImageOptimizer`, `ManageHomeContent`, `HomeContent`, `BlogController`, `Post`, `AdminPanelProvider`, `routes/web.php`, `phpunit.xml`, `vite.config.js`, `postcss.config.js`, `font-links.blade.php`.
- Grep view 2026-11-28: YouTube ID hardcode, 5 TODO `route()` + 1 TODO video, fallback keys, `$publicMenu`.
- Schema: Laravel Boost `database-schema` (2026-11-28).
- `Task/TASK3.MD` (keputusan arsitektur); `Memory.md` (klaim `[unverified]` bila tidak diverifikasi ulang).
