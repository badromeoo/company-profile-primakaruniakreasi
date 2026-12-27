<?php

namespace Tests\Feature\Admin;

use App\Enums\PostStatus;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FilamentPostValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_slug_is_limited_to_seventy_characters(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $post = Post::factory()->create(['slug' => 'slug-awal']);

        Livewire::test(EditPost::class, ['record' => $post->getRouteKey()])
            ->fillForm(['slug' => str_repeat('a', 71)])
            ->call('save')
            ->assertHasFormErrors(['slug' => ['max']]);

        $this->assertSame('slug-awal', $post->fresh()->slug);
    }

    public function test_post_slug_must_use_lowercase_hyphenated_format(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $post = Post::factory()->create(['slug' => 'slug-awal']);

        Livewire::test(EditPost::class, ['record' => $post->getRouteKey()])
            ->fillForm(['slug' => 'Slug_Tidak_Valid'])
            ->call('save')
            ->assertHasFormErrors(['slug' => ['regex']]);

        $this->assertSame('slug-awal', $post->fresh()->slug);
    }

    public function test_featured_image_requires_descriptive_alt_text(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
        $post = Post::factory()->create();

        Livewire::test(EditPost::class, ['record' => $post->getRouteKey()])
            ->fillForm([
                'featured_image' => UploadedFile::fake()->image('featured.jpg', 1600, 900),
                'featured_image_alt' => null,
            ])
            ->call('save')
            ->assertHasFormErrors(['featured_image_alt' => ['required_with']]);

        $this->assertNull($post->fresh()->featured_image);
        $this->assertNull($post->fresh()->featured_image_alt);
    }

    #[DataProvider('statusesRequiringPublishDate')]
    public function test_publish_date_is_required_for_published_and_scheduled_posts(string $status): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $post = Post::factory()->create();

        Livewire::test(EditPost::class, ['record' => $post->getRouteKey()])
            ->fillForm([
                'status' => $status,
                'published_at' => null,
            ])
            ->call('save')
            ->assertHasFormErrors(['published_at' => ['required_if']]);

        $this->assertSame(PostStatus::Draft, $post->fresh()->status);
        $this->assertNull($post->fresh()->published_at);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function statusesRequiringPublishDate(): array
    {
        return [
            'published' => [PostStatus::Published->value],
            'scheduled' => [PostStatus::Scheduled->value],
        ];
    }
}
