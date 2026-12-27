<?php

namespace Tests\Feature;

use App\Models\HomeContent;
use Database\Seeders\HomeContentSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class HomeContentSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_default_home_content_is_seeded_for_each_section_group(): void
    {
        $this->seed(HomeContentSeeder::class);

        $this->assertDatabaseCount('home_contents', 26);
        $this->assertDatabaseHas('home_contents', [
            'section_key' => 'hero_title',
            'content_value' => 'Grow Your Business With Digital Solutions That Work',
            'group' => 'hero',
        ]);
        $this->assertDatabaseHas('home_contents', [
            'section_key' => 'hero_video_id',
            'content_value' => 'zuEcnUWsWg0',
            'group' => 'hero',
        ]);
        $this->assertDatabaseHas('home_contents', [
            'section_key' => 'about_body',
            'group' => 'about',
        ]);
        $this->assertDatabaseHas('home_contents', [
            'section_key' => 'about_text',
            'group' => 'about',
        ]);
        $this->assertDatabaseHas('home_contents', [
            'section_key' => 'services_title',
            'group' => 'services',
        ]);
        $this->assertDatabaseHas('home_contents', [
            'section_key' => 'cta_button_text',
            'content_value' => 'Start a Conversation',
            'group' => 'cta',
        ]);
        $this->assertDatabaseHas('home_contents', [
            'section_key' => 'clients_title',
            'group' => 'clients',
        ]);
        $this->assertDatabaseHas('home_contents', [
            'section_key' => 'faq_text',
            'group' => 'faq',
        ]);
    }

    public function test_section_summary_rows_are_seeded_with_public_fallback_values(): void
    {
        $this->seed(HomeContentSeeder::class);

        $sectionSummaries = [
            [
                'section_key' => 'clients_title',
                'content_value' => 'Our Clients',
                'group' => 'clients',
            ],
            [
                'section_key' => 'clients_text',
                'content_value' => 'Kami dipercaya oleh instansi, UMKM, dan brand yang ingin tampil lebih profesional di dunia digital.',
                'group' => 'clients',
            ],
            [
                'section_key' => 'projects_title',
                'content_value' => 'Projects',
                'group' => 'projects',
            ],
            [
                'section_key' => 'projects_text',
                'content_value' => 'Sebagian proyek pilihan yang menunjukkan cara kami membantu klien mengubah ide menjadi hasil yang terukur.',
                'group' => 'projects',
            ],
            [
                'section_key' => 'blog_title',
                'content_value' => 'Blog',
                'group' => 'blog',
            ],
            [
                'section_key' => 'blog_text',
                'content_value' => 'Insight, tips, dan kabar terbaru seputar desain, teknologi, dan pertumbuhan bisnis digital.',
                'group' => 'blog',
            ],
            [
                'section_key' => 'faq_title',
                'content_value' => 'FAQ',
                'group' => 'faq',
            ],
            [
                'section_key' => 'faq_text',
                'content_value' => 'Jawaban atas pertanyaan yang paling sering kami terima soal proses, waktu pengerjaan, dan biaya.',
                'group' => 'faq',
            ],
        ];

        foreach ($sectionSummaries as $sectionSummary) {
            $this->assertDatabaseHas('home_contents', $sectionSummary);
        }
    }

    public function test_seeding_twice_does_not_create_duplicate_content(): void
    {
        $this->seed(HomeContentSeeder::class);
        $this->seed(HomeContentSeeder::class);

        $this->assertDatabaseCount('home_contents', 26);
    }

    public function test_reseeding_does_not_overwrite_admin_edited_content(): void
    {
        $this->seed(HomeContentSeeder::class);

        HomeContent::query()
            ->where('section_key', 'hero_title')
            ->update([
                'content_value' => 'Admin Edited Hero Title',
                'group' => 'hero_revised',
            ]);

        $this->seed(HomeContentSeeder::class);

        $this->assertDatabaseHas('home_contents', [
            'section_key' => 'hero_title',
            'content_value' => 'Admin Edited Hero Title',
            'group' => 'hero_revised',
        ]);
        $this->assertDatabaseCount('home_contents', 26);
    }
}
