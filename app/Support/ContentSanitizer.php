<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class ContentSanitizer
{
    /**
     * Upper bound for sanitized content, in bytes.
     */
    private const MAX_CONTENT_LENGTH = 200_000;

    public function sanitize(?string $content): string
    {
        return $this->sanitizer()->sanitize((string) $content);
    }

    private function sanitizer(): HtmlSanitizer
    {
        $config = (new HtmlSanitizerConfig)
            ->allowSafeElements()
            ->withMaxInputLength(self::MAX_CONTENT_LENGTH)
            ->allowRelativeLinks()
            ->allowRelativeMedias()
            ->allowAttribute('target', ['a'])
            ->allowAttribute('loading', ['img'])
            ->forceAttribute('a', 'rel', 'noopener noreferrer');

        return new HtmlSanitizer($config);
    }
}
