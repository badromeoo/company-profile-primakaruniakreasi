<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Faq;
use App\Models\HomeContent;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetailPagesFrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_index_and_show_only_expose_active_services(): void
    {
        $first = Service::factory()->create(['title' => 'Layanan Utama', 'sort_order' => 1]);
        Service::factory()->create(['title' => 'Layanan Kedua', 'sort_order' => 2]);
        $inactive = Service::factory()->inactive()->create(['title' => 'Layanan Tersembunyi']);

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSeeInOrder(['Layanan Utama', 'Layanan Kedua'])
            ->assertDontSee('Layanan Tersembunyi');

        $this->get(route('services.show', $first))
            ->assertOk()
            ->assertSee('Layanan Utama');

        $this->get(route('services.show', $inactive))->assertNotFound();
    }

    public function test_clients_index_and_show_display_active_clients_and_related_projects(): void
    {
        $client = Client::factory()->create(['name' => 'Klien Utama', 'sort_order' => 1]);
        $inactiveClient = Client::factory()->inactive()->create(['name' => 'Klien Tersembunyi']);
        Project::factory()->create(['title' => 'Proyek Klien Utama', 'client_id' => $client->id]);
        Project::factory()->inactive()->create(['title' => 'Proyek Nonaktif', 'client_id' => $client->id]);

        $this->get(route('clients.index'))
            ->assertOk()
            ->assertSee('Klien Utama')
            ->assertDontSee('Klien Tersembunyi');

        $this->get(route('clients.show', $client))
            ->assertOk()
            ->assertSee('Klien Utama')
            ->assertSee('Proyek Klien Utama')
            ->assertDontSee('Proyek Nonaktif');

        $this->get(route('clients.show', $inactiveClient))->assertNotFound();
    }

    public function test_projects_index_and_show_only_expose_active_projects(): void
    {
        $client = Client::factory()->create(['name' => 'Klien Proyek']);
        $project = Project::factory()->create([
            'title' => 'Proyek Unggulan',
            'client_id' => $client->id,
        ]);
        $inactive = Project::factory()->inactive()->create(['title' => 'Proyek Tersembunyi']);

        $this->get(route('projects.index'))
            ->assertOk()
            ->assertSee('Proyek Unggulan')
            ->assertDontSee('Proyek Tersembunyi');

        $this->get(route('projects.show', $project))
            ->assertOk()
            ->assertSee('Proyek Unggulan')
            ->assertSee('Klien Proyek');

        $this->get(route('projects.show', $inactive))->assertNotFound();
    }

    public function test_about_page_renders_the_dedicated_body_content(): void
    {
        HomeContent::create([
            'section_key' => 'about_title',
            'content_value' => 'Tentang PRIMA',
            'group' => 'about',
        ]);
        HomeContent::create([
            'section_key' => 'about_text',
            'content_value' => 'Ringkasan perusahaan.',
            'group' => 'about',
        ]);
        HomeContent::create([
            'section_key' => 'about_body',
            'content_value' => '<p>Isi lengkap halaman tentang perusahaan.</p>',
            'group' => 'about',
        ]);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Tentang PRIMA')
            ->assertSee('Ringkasan perusahaan.')
            ->assertSee('<p>Isi lengkap halaman tentang perusahaan.</p>', false);
    }

    public function test_faq_page_orders_active_questions_and_hides_inactive_ones(): void
    {
        Faq::factory()->create(['question' => 'Pertanyaan pertama?', 'sort_order' => 1]);
        Faq::factory()->create(['question' => 'Pertanyaan kedua?', 'sort_order' => 2]);
        Faq::factory()->inactive()->create(['question' => 'Pertanyaan tersembunyi?', 'sort_order' => 3]);

        $this->get(route('faq.index'))
            ->assertOk()
            ->assertSeeInOrder(['Pertanyaan pertama?', 'Pertanyaan kedua?'])
            ->assertDontSee('Pertanyaan tersembunyi?');
    }

    public function test_home_uses_service_records_and_links_all_sections_to_detail_pages(): void
    {
        $service = Service::factory()->create(['title' => 'Layanan Dari CMS']);
        Service::factory()->inactive()->create(['title' => 'Layanan Nonaktif']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Layanan Dari CMS')
            ->assertDontSee('Layanan Nonaktif')
            ->assertSee(route('services.show', $service), false)
            ->assertSee(route('services.index'), false)
            ->assertSee(route('clients.index'), false)
            ->assertSee(route('projects.index'), false)
            ->assertSee(route('about'), false)
            ->assertSee(route('faq.index'), false);
    }
}
