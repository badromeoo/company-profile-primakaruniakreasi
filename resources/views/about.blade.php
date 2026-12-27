<x-public-layout :title="$title" :description="$description" :seo="seo()->for($seoData)">
    <main class="mx-auto flex w-full max-w-7xl flex-col gap-6 px-4 py-10 sm:px-6 lg:gap-8 lg:px-8 lg:py-14">
        <nav aria-label="Breadcrumb" class="text-meta text-gray-600">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a href="{{ route('home') }}" class="transition hover:text-gray-900">{{ __('Home') }}</a></li>
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="text-gray-900">{{ __('Tentang Kami') }}</li>
            </ol>
        </nav>

        <section class="rounded-3xl bg-white/30 p-8 shadow-sm ring-1 ring-white/60 backdrop-blur-sm sm:p-10">
            <p class="text-meta font-semibold uppercase tracking-widest text-indigo-600">{{ __('Tentang Kami') }}</p>
            <h1 class="mt-3 text-hero font-bold">{{ $title }}</h1>
            <p class="mt-4 max-w-3xl text-lead text-gray-600">{{ $description }}</p>

            <div class="mt-8 max-w-none text-body text-gray-700 [&_a]:font-semibold [&_a]:text-indigo-600 [&_a]:underline [&_a]:underline-offset-2 [&_blockquote]:mt-6 [&_blockquote]:border-l-4 [&_blockquote]:border-indigo-200 [&_blockquote]:pl-4 [&_blockquote]:italic [&_h2]:mt-10 [&_h2]:text-h2 [&_h2]:font-bold [&_h2]:text-gray-900 [&_h3]:mt-8 [&_h3]:text-h3 [&_h3]:font-semibold [&_h3]:text-gray-900 [&_li]:mt-2 [&_ol]:mt-4 [&_ol]:list-decimal [&_ol]:pl-6 [&_p]:mt-4 [&_strong]:font-semibold [&_ul]:mt-4 [&_ul]:list-disc [&_ul]:pl-6">
                {!! $aboutBody !!}
            </div>
        </section>
    </main>
</x-public-layout>
