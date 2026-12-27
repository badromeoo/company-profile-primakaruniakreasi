<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Faq;
use App\Models\Project;
use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetailPagesSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_detail_content_seeders_are_idempotent_and_additive(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('home_contents', 26);
        $this->assertDatabaseCount('services', 3);
        $this->assertDatabaseCount('clients', 3);
        $this->assertDatabaseCount('projects', 3);
        $this->assertDatabaseCount('faqs', 5);

        $service = Service::query()->where('slug', 'web-development')->firstOrFail();
        $service->update(['title' => 'Judul Diubah Admin']);

        $this->seed(ServiceSeeder::class);

        $this->assertSame('Judul Diubah Admin', $service->fresh()->title);
    }

    public function test_seeded_projects_are_linked_to_seeded_clients(): void
    {
        $this->seed(DatabaseSeeder::class);

        $project = Project::query()->where('slug', 'portal-layanan-nusantara-sehat')->firstOrFail();

        $this->assertInstanceOf(Client::class, $project->client);
        $this->assertSame('nusantara-sehat', $project->client->slug);
        $this->assertSame(5, Faq::query()->active()->count());
    }
}
