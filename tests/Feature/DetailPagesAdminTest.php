<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageHomeContent;
use App\Filament\Resources\Clients\ClientResource;
use App\Filament\Resources\Clients\Pages\EditClient;
use App\Filament\Resources\Faqs\FaqResource;
use App\Filament\Resources\Faqs\Pages\EditFaq;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Resources\Services\Pages\CreateService;
use App\Filament\Resources\Services\ServiceResource;
use App\Models\Client;
use App\Models\Faq;
use App\Models\HomeContent;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\HomeContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DetailPagesAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_browse_create_and_edit_detail_content_resources(): void
    {
        $admin = User::factory()->admin()->create();
        $service = Service::factory()->create(['title' => 'Layanan Admin']);
        $client = Client::factory()->create(['name' => 'Klien Admin']);
        $project = Project::factory()->create(['title' => 'Proyek Admin', 'client_id' => $client->id]);
        $faq = Faq::factory()->create(['question' => 'Pertanyaan Admin?']);

        $resources = [
            [ServiceResource::class, $service, 'Layanan Admin'],
            [ClientResource::class, $client, 'Klien Admin'],
            [ProjectResource::class, $project, 'Proyek Admin'],
            [FaqResource::class, $faq, 'Pertanyaan Admin?'],
        ];

        foreach ($resources as [$resource, $record, $visibleText]) {
            $this->actingAs($admin)->get($resource::getUrl('index'))
                ->assertOk()
                ->assertSee($visibleText);
            $this->actingAs($admin)->get($resource::getUrl('create'))->assertOk();
            $this->actingAs($admin)->get($resource::getUrl('edit', ['record' => $record]))->assertOk();
        }
    }

    public function test_non_admin_users_cannot_browse_detail_content_resources(): void
    {
        $user = User::factory()->create();

        foreach ([ServiceResource::class, ClientResource::class, ProjectResource::class, FaqResource::class] as $resource) {
            $this->actingAs($user)->get($resource::getUrl('index'))->assertForbidden();
        }
    }

    public function test_admin_creates_a_service_with_sanitized_rich_content(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateService::class)
            ->fillForm([
                'title' => 'Konsultasi Digital',
                'slug' => 'konsultasi-digital',
                'excerpt' => 'Ringkasan konsultasi digital.',
                'content' => '<p>Konten aman</p><script>alert("xss")</script><p onclick="alert(1)">Teks aman</p>',
                'is_active' => true,
                'sort_order' => 7,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $service = Service::query()->where('slug', 'konsultasi-digital')->firstOrFail();

        $this->assertSame('Konsultasi Digital', $service->title);
        $this->assertSame(7, $service->sort_order);
        $this->assertStringContainsString('<p>Konten aman</p>', $service->content);
        $this->assertStringNotContainsString('<script', $service->content);
        $this->assertStringNotContainsString('onclick', $service->content);
    }

    public function test_service_slug_must_use_lowercase_hyphenated_format(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateService::class)
            ->fillForm([
                'title' => 'Layanan Tidak Valid',
                'slug' => 'Slug Tidak Valid',
                'excerpt' => 'Ringkasan.',
                'content' => '<p>Konten.</p>',
                'is_active' => true,
                'sort_order' => 0,
            ])
            ->call('create')
            ->assertHasFormErrors(['slug' => ['regex']]);

        $this->assertDatabaseMissing('services', ['slug' => 'Slug Tidak Valid']);
    }

    public function test_admin_can_create_a_project_linked_to_a_client(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $client = Client::factory()->create();

        Livewire::test(CreateProject::class)
            ->fillForm([
                'title' => 'Proyek Baru Klien',
                'slug' => 'proyek-baru-klien',
                'excerpt' => 'Ringkasan proyek baru.',
                'content' => '<p>Konten proyek baru.</p>',
                'client_id' => $client->id,
                'project_url' => 'https://example.com/proyek',
                'completed_at' => '2026-10-15',
                'sort_order' => 2,
                'is_featured' => true,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $project = Project::query()->where('slug', 'proyek-baru-klien')->firstOrFail();

        $this->assertSame($client->id, $project->client_id);
        $this->assertTrue($project->is_featured);
        $this->assertSame('2026-10-15', $project->completed_at?->toDateString());
    }

    public function test_admin_can_update_client_and_faq_content(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $client = Client::factory()->create();
        $faq = Faq::factory()->create();

        Livewire::test(EditClient::class, ['record' => $client->getRouteKey()])
            ->fillForm([
                'name' => 'Nama Klien Baru',
                'slug' => 'nama-klien-baru',
                'excerpt' => 'Ringkasan klien baru.',
                'content' => '<p>Konten klien baru.</p>',
                'website_url' => 'https://example.com',
                'is_active' => false,
                'sort_order' => 4,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'name' => 'Nama Klien Baru',
            'slug' => 'nama-klien-baru',
            'is_active' => false,
            'sort_order' => 4,
        ]);

        Livewire::test(EditFaq::class, ['record' => $faq->getRouteKey()])
            ->fillForm([
                'question' => 'Pertanyaan baru?',
                'answer' => 'Jawaban baru.',
                'is_active' => true,
                'sort_order' => 2,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('faqs', [
            'id' => $faq->id,
            'question' => 'Pertanyaan baru?',
            'answer' => 'Jawaban baru.',
            'sort_order' => 2,
        ]);
    }

    public function test_about_body_is_sanitized_before_saving(): void
    {
        $this->seed(HomeContentSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(ManageHomeContent::class)
            ->fillForm([
                'about_body' => '<p>Isi Aman</p><script>alert("xss")</script><p onclick="alert(1)">Paragraf</p>',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $content = HomeContent::query()->where('section_key', 'about_body')->value('content_value');

        $this->assertStringContainsString('<p>Isi Aman</p>', $content);
        $this->assertStringNotContainsString('<script', $content);
        $this->assertStringNotContainsString('onclick', $content);
    }
}
