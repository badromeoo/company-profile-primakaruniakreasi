<?php

namespace Tests\Feature\Front;

use App\Models\Category;
use App\Models\Client;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogSitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_static_pages_published_posts_and_categories(): void
    {
        $category = Category::factory()->create(['slug' => 'kategori-sitemap']);
        $post = Post::factory()->published()->create(['slug' => 'posting-sitemap']);
        $draft = Post::factory()->create(['slug' => 'draf-sitemap']);
        $service = Service::factory()->create(['slug' => 'layanan-sitemap']);
        $inactiveService = Service::factory()->inactive()->create(['slug' => 'layanan-tersembunyi']);
        $client = Client::factory()->create(['slug' => 'klien-sitemap']);
        $project = Project::factory()->create(['slug' => 'proyek-sitemap', 'client_id' => $client->id]);
        $inactiveProject = Project::factory()->inactive()->create(['slug' => 'proyek-tersembunyi']);
        Faq::factory()->create();

        $response = $this->get(route('sitemap'));

        $response
            ->assertOk()
            ->assertHeader('Content-Type', 'text/xml; charset=utf-8')
            ->assertSee('<urlset', false)
            ->assertSee(route('home'), false)
            ->assertSee(route('services.index'), false)
            ->assertSee(route('clients.index'), false)
            ->assertSee(route('projects.index'), false)
            ->assertSee(route('about'), false)
            ->assertSee(route('faq.index'), false)
            ->assertSee(route('services.show', $service), false)
            ->assertSee(route('clients.show', $client), false)
            ->assertSee(route('projects.show', $project), false)
            ->assertDontSee($inactiveService->slug)
            ->assertDontSee($inactiveProject->slug)
            ->assertSee(route('blog.index'), false)
            ->assertSee(route('blog.category', $category), false)
            ->assertSee(route('blog.show', $post), false)
            ->assertDontSee($draft->slug);
    }

    public function test_sitemap_includes_last_modified_dates(): void
    {
        $post = Post::factory()->published()->create();

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee('<lastmod>', false)
            ->assertSee($post->updated_at->toAtomString(), false);
    }
}
