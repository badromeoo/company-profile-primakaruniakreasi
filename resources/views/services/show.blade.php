<x-public-layout :title="$service->title" :description="$service->excerpt" :seo="seo()->for($seoData)">
    <main class="mx-auto flex w-full max-w-7xl flex-col gap-6 px-4 py-10 sm:px-6 lg:gap-8 lg:px-8 lg:py-14">
        <nav aria-label="Breadcrumb" class="text-meta text-gray-600">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a href="{{ route('home') }}" class="transition hover:text-gray-900">{{ __('Home') }}</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('services.index') }}" class="transition hover:text-gray-900">{{ __('Layanan') }}</a></li>
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="text-gray-900">{{ $service->title }}</li>
            </ol>
        </nav>

        <article class="rounded-3xl bg-white/30 p-8 shadow-sm ring-1 ring-white/60 backdrop-blur-sm sm:p-10">
            <header class="max-w-3xl">
                <p class="text-meta font-semibold uppercase tracking-widest text-indigo-600">{{ __('Layanan') }}</p>
                <h1 class="mt-3 text-hero font-bold">{{ $service->title }}</h1>
                @if ($service->excerpt)
                    <p class="mt-4 text-lead text-gray-600">{{ $service->excerpt }}</p>
                @endif
            </header>

            <div class="mt-8 max-w-none text-body text-gray-700 [&_a]:font-semibold [&_a]:text-indigo-600 [&_a]:underline [&_a]:underline-offset-2 [&_blockquote]:mt-6 [&_blockquote]:border-l-4 [&_blockquote]:border-indigo-200 [&_blockquote]:pl-4 [&_blockquote]:italic [&_h2]:mt-10 [&_h2]:text-h2 [&_h2]:font-bold [&_h2]:text-gray-900 [&_h3]:mt-8 [&_h3]:text-h3 [&_h3]:font-semibold [&_h3]:text-gray-900 [&_img]:mt-6 [&_img]:rounded-2xl [&_li]:mt-2 [&_ol]:mt-4 [&_ol]:list-decimal [&_ol]:pl-6 [&_p]:mt-4 [&_strong]:font-semibold [&_ul]:mt-4 [&_ul]:list-disc [&_ul]:pl-6">
                {!! $service->content !!}
            </div>
        </article>

        @if ($related->isNotEmpty())
            <section class="rounded-3xl bg-white/30 p-8 shadow-sm ring-1 ring-white/60 backdrop-blur-sm sm:p-10">
                <h2 class="text-h2 font-bold">{{ __('Layanan lainnya') }}</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $relatedService)
                        <article class="rounded-2xl bg-white/45 p-6 shadow-sm ring-1 ring-white/70 backdrop-blur-sm">
                            <h3 class="text-h3 font-semibold">
                                <a href="{{ route('services.show', $relatedService) }}" class="transition hover:text-indigo-600">
                                    {{ $relatedService->title }}
                                </a>
                            </h3>
                            <p class="mt-3 text-meta text-gray-600">{{ $relatedService->excerpt }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="rounded-3xl bg-white/35 p-10 text-center shadow-sm ring-1 ring-white/60 backdrop-blur-sm sm:p-14">
            <h2 class="text-h2 font-bold">{{ __('Siap mendiskusikan kebutuhan Anda?') }}</h2>
            <p class="mx-auto mt-4 max-w-2xl text-lead text-gray-600">{{ __('Hubungi tim kami untuk menemukan solusi yang paling sesuai dengan tujuan bisnis Anda.') }}</p>
            <div class="mt-8">
                <a href="mailto:{{ config('mail.from.address') }}" class="inline-flex items-center rounded-md bg-gray-900 px-5 py-3 text-meta font-semibold text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    {{ __('Hubungi Kami') }}
                </a>
            </div>
        </section>
    </main>
</x-public-layout>
