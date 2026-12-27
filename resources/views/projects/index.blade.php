<x-public-layout :title="$title" :description="$description" :seo="seo()->for($seoData)">
    <main class="mx-auto flex w-full max-w-7xl flex-col gap-6 px-4 py-10 sm:px-6 lg:gap-8 lg:px-8 lg:py-14">
        <section class="rounded-3xl bg-white/30 p-8 shadow-sm ring-1 ring-white/60 backdrop-blur-sm sm:p-10">
            <p class="text-meta font-semibold uppercase tracking-widest text-indigo-600">{{ __('Proyek') }}</p>
            <h1 class="mt-3 text-hero font-bold">{{ $title }}</h1>
            <p class="mt-4 max-w-3xl text-lead text-gray-600">{{ $description }}</p>
        </section>

        <section class="rounded-3xl bg-white/25 p-6 shadow-sm ring-1 ring-white/60 backdrop-blur-sm sm:p-8">
            @if ($projects->isEmpty())
                <div class="py-12 text-center">
                    <h2 class="text-h2 font-bold">{{ __('Belum ada proyek') }}</h2>
                    <p class="mt-3 text-lead text-gray-600">{{ __('Portofolio proyek akan tampil di sini setelah ditambahkan melalui CMS.') }}</p>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $project)
                        <article class="flex flex-col rounded-2xl bg-white/45 p-6 shadow-sm ring-1 ring-white/70 backdrop-blur-sm">
                            @if ($project->client)
                                <p class="text-meta font-semibold uppercase tracking-widest text-indigo-600">{{ $project->client->name }}</p>
                            @endif
                            <h2 class="mt-2 text-h3 font-semibold">
                                <a href="{{ route('projects.show', $project) }}" class="transition hover:text-indigo-600">
                                    {{ $project->title }}
                                </a>
                            </h2>
                            <p class="mt-3 text-meta text-gray-600">{{ $project->excerpt }}</p>
                            <div class="mt-auto flex items-center justify-between gap-3 pt-5 text-meta">
                                <a href="{{ route('projects.show', $project) }}" class="font-semibold text-indigo-600 transition hover:text-indigo-500">
                                    {{ __('Lihat detail') }} &rarr;
                                </a>
                                @if ($project->completed_at)
                                    <time datetime="{{ $project->completed_at->toDateString() }}" class="text-gray-500">
                                        {{ $project->completed_at->translatedFormat('M Y') }}
                                    </time>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
</x-public-layout>
