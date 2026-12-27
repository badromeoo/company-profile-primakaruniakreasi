<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Client;
use App\Models\Faq;
use App\Models\HomeContent;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class SitemapController extends Controller
{
    /**
     * Render the public XML sitemap for static pages, categories, and published posts.
     */
    public function __invoke(Request $request): SymfonyResponse
    {
        $homeLastModified = HomeContent::query()->max('updated_at');
        $blogLastModified = Post::query()->published()->max('updated_at');
        $faqLastModified = Faq::query()->active()->max('updated_at');

        $sitemap = Sitemap::create()
            ->add(
                Url::create(route('home'))
                    ->setLastModificationDate($this->toCarbon($homeLastModified))
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    ->setPriority(1.0)
            )
            ->add(
                Url::create(route('services.index'))
                    ->setLastModificationDate($this->toCarbon(Service::query()->active()->max('updated_at') ?: $homeLastModified))
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    ->setPriority(0.9)
            )
            ->add(
                Url::create(route('clients.index'))
                    ->setLastModificationDate($this->toCarbon(Client::query()->active()->max('updated_at') ?: $homeLastModified))
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    ->setPriority(0.8)
            )
            ->add(
                Url::create(route('projects.index'))
                    ->setLastModificationDate($this->toCarbon(Project::query()->active()->max('updated_at') ?: $homeLastModified))
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    ->setPriority(0.9)
            )
            ->add(
                Url::create(route('about'))
                    ->setLastModificationDate($this->toCarbon($homeLastModified))
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                    ->setPriority(0.7)
            )
            ->add(
                Url::create(route('faq.index'))
                    ->setLastModificationDate($this->toCarbon($faqLastModified ?: $homeLastModified))
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                    ->setPriority(0.7)
            )
            ->add(
                Url::create(route('blog.index'))
                    ->setLastModificationDate($this->toCarbon($blogLastModified))
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                    ->setPriority(0.9)
            );

        Category::query()
            ->orderBy('name')
            ->get(['id', 'slug', 'updated_at'])
            ->each(function (Category $category) use ($sitemap): void {
                $sitemap->add(
                    Url::create(route('blog.category', $category))
                        ->setLastModificationDate($this->toCarbon($category->updated_at))
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                        ->setPriority(0.7)
                );
            });

        Service::query()
            ->active()
            ->orderBy('sort_order')
            ->get(['slug', 'updated_at'])
            ->each(function (Service $service) use ($sitemap): void {
                $sitemap->add(
                    Url::create(route('services.show', $service))
                        ->setLastModificationDate($this->toCarbon($service->updated_at))
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                        ->setPriority(0.7)
                );
            });

        Client::query()
            ->active()
            ->orderBy('sort_order')
            ->get(['slug', 'updated_at'])
            ->each(function (Client $client) use ($sitemap): void {
                $sitemap->add(
                    Url::create(route('clients.show', $client))
                        ->setLastModificationDate($this->toCarbon($client->updated_at))
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                        ->setPriority(0.7)
                );
            });

        Project::query()
            ->active()
            ->orderBy('sort_order')
            ->get(['slug', 'updated_at'])
            ->each(function (Project $project) use ($sitemap): void {
                $sitemap->add(
                    Url::create(route('projects.show', $project))
                        ->setLastModificationDate($this->toCarbon($project->updated_at))
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                        ->setPriority(0.7)
                );
            });

        Post::query()
            ->published()
            ->latest('published_at')
            ->get(['slug', 'updated_at'])
            ->each(function (Post $post) use ($sitemap): void {
                $sitemap->add(
                    Url::create(route('blog.show', $post))
                        ->setLastModificationDate($this->toCarbon($post->updated_at))
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                        ->setPriority(0.8)
                );
            });

        return $sitemap->toResponse($request);
    }

    private function toCarbon(mixed $date): Carbon
    {
        return $date ? Carbon::parse($date) : now();
    }
}
