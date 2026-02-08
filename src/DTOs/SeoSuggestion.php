<?php

namespace Refinder\LaravelSdk\DTOs;

class SeoSuggestion
{
    public function __construct(
        public readonly string $category,    // content, technical, structure, keywords
        public readonly string $priority,    // high, medium, low
        public readonly string $suggestion,
        public readonly string $details,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            category: $data['category'],
            priority: $data['priority'],
            suggestion: $data['suggestion'],
            details: $data['details'],
        );
    }

    public function isHighPriority(): bool
    {
        return $this->priority === 'high';
    }
}
