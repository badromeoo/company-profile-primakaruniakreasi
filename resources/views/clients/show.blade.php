<x-public-layout :title="$client->name" :description="$client->excerpt" :seo="seo()->for($seoData)">
    <main class="mx-auto flex w-full max-w-7xl flex-col gap-6 px-4 py-10 sm:px-6 lg:gap-8 lg:px-8 lg:py-14">
        <nav aria-label="Breadcrumb" class="text-meta text-gray-600">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a href="{{ route('home') }}" class="transition hover:text-gray-900">{{ __('Home') }}</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('clients.index') }}" class="transition hover:text-gray-900">{{ __('Klien') }}</a></li>
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="text-gray-900">{{ $client->name }}</li>
            </ol>
        </nav>

        <article class="rounded-3xl bg-white/30 p-8 shadow-sm ring-1 ring-white/60 backdrop-blur-sm sm:p-10">
            <header class="max-w-3xl">
                <p class="text-meta font-semibold uppercase tracking-widest text-indigo-600">{{ __('Klien') }}</p>
                <h1 class="mt-3 text-hero font-bold">{{ $client->name }}</h1>
                @if ($client->excerpt)
                    <p class="mt-4 text-lead text-gray-600">{{ $client->excerpt }}</p>
                @endif
                @if ($client->website_url)
                    <a href="{{ $client->website_url }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex text-meta font-semibold text-indigo-600 transition hover:text-indigo-500">
                        {{ __('Kunjungi website') }} &rarr;
                    </a>
                @endif
            </header>

            <div class="mt-8 max-w-none text-body text-gray-700 [&_a]:font-semibold [&_a]:text-indigo-600 [&_a]:underline [&_a]:underline-offset-2 [&_h2]:mt-10 [&_h2]:text-h2 [&_h2]:font-bold [&_h2]:text-gray-900 [&_h3]:mt-8 [&_h3]:text-h3 [&_h3]:font-semibold [&_h3]:text-gray-900 [&_li]:mt-2 [&_ol]:mt-4 [&_ol]:list-decimal [&_ol]:pl-6 [&_p]:mt-4 [&_ul]:mt-4 [&_ul]:list-disc [&_ul]:pl-6">
                {!! $client->content !!}
            </div>
        </article>

        @if ($projects->isNotEmpty())
            <section class="rounded-3xl bg-white/30 p-8 shadow-sm ring-1 ring-white/60 backdrop-blur-sm sm:p-10">
                <h2 class="text-h2 font-bold">{{ __('Proyek terkait') }}</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $project)
                        <article class="flex flex-col rounded-2xl bg-white/45 p-6 shadow-sm ring-1 ring-white/70 backdrop-blur-sm">
                            <h3 class="text-h3 font-semibold">
                                <a href="{{ route('projects.show', $project) }}" class="transition hover:text-indigo-600">
                                    {{ $project->title }}
                                </a>
                            </h3>
                            <p class="mt-3 text-meta text-gray-600">{{ $project->excerpt }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
</x-public-layout>
