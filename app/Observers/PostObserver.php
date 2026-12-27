<?php

namespace App\Observers;

use App\Models\Post;
use App\Models\PostSlugRedirect;
use App\Support\ContentSanitizer;
use Illuminate\Support\Str;

class PostObserver
{
    /**
     * Average adult reading speed, in words per minute.
     */
    private const WORDS_PER_MINUTE = 200;

    /**
     * Sanitize the HTML content and recalculate the reading time before saving.
     */
    public function saving(Post $post): void
    {
        $post->content = app(ContentSanitizer::class)->sanitize($post->content);
        $post->reading_time = $this->calculateReadingTime($post->content);
    }

    /**
     * Remember the previous slug so the public route can issue a permanent redirect.
     */
    public function updating(Post $post): void
    {
        if (! $post->isDirty('slug')) {
            return;
        }

        $oldSlug = (string) $post->getOriginal('slug');

        if ($oldSlug === '' || $oldSlug === (string) $post->slug) {
            return;
        }

        PostSlugRedirect::query()->updateOrCreate(
            ['old_slug' => $oldSlug],
            ['post_id' => $post->getKey()],
        );
    }

    private function calculateReadingTime(string $content): int
    {
        $words = Str::wordCount(strip_tags($content));

        return $words === 0 ? 0 : (int) ceil($words / self::WORDS_PER_MINUTE);
    }
}
