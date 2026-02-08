<?php

namespace Refinder\LaravelSdk\DTOs;

class SeoInput
{
    public function __construct(
        public readonly string $content,
        public readonly ?string $url = null,
        public readonly string $contentType = 'page',
        public readonly string $language = 'en',
        public readonly string $depth = 'advanced',
        public readonly array $targetKeywords = [],
        public readonly ?string $brandName = null,
        public readonly ?string $industry = null,
    ) {}

    public function toArray(): array
    {
        return array_filter([
            'content' => $this->content,
            'url' => $this->url,
            'content_type' => $this->contentType,
            'language' => $this->language,
            'depth' => $this->depth,
            'target_keywords' => $this->targetKeywords ?: null,
            'brand_name' => $this->brandName,
            'industry' => $this->industry,
        ], fn ($v) => $v !== null);
    }
}
