<x-public-layout :title="$title" :description="$description" :seo="seo()->for($seoData)">
    <main class="mx-auto flex w-full max-w-7xl flex-col gap-6 px-4 py-10 sm:px-6 lg:gap-8 lg:px-8 lg:py-14">
        <section class="rounded-3xl bg-white/30 p-8 shadow-sm ring-1 ring-white/60 backdrop-blur-sm sm:p-10">
            <p class="text-meta font-semibold uppercase tracking-widest text-indigo-600">{{ __('FAQ') }}</p>
            <h1 class="mt-3 text-hero font-bold">{{ $title }}</h1>
            <p class="mt-4 max-w-3xl text-lead text-gray-600">{{ $description }}</p>
        </section>

        <section class="rounded-3xl bg-white/25 p-6 shadow-sm ring-1 ring-white/60 backdrop-blur-sm sm:p-8">
            @if ($faqs->isEmpty())
                <div class="py-12 text-center">
                    <h2 class="text-h2 font-bold">{{ __('Belum ada FAQ') }}</h2>
                    <p class="mt-3 text-lead text-gray-600">{{ __('Pertanyaan umum akan tampil di sini setelah ditambahkan melalui CMS.') }}</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($faqs as $faq)
                        <details class="group rounded-2xl bg-white/45 px-5 py-4 ring-1 ring-white/70 backdrop-blur-sm">
                            <summary class="cursor-pointer list-none text-h3 font-semibold text-gray-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                                <span class="flex items-center justify-between gap-4">
                                    <span>{{ $faq->question }}</span>
                                    <span aria-hidden="true" class="text-indigo-600 transition group-open:rotate-45">+</span>
                                </span>
                            </summary>
                            <p class="mt-3 whitespace-pre-line text-body text-gray-600">{{ $faq->answer }}</p>
                        </details>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
</x-public-layout>
