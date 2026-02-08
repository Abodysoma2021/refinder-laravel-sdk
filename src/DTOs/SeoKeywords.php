<?php

namespace Refinder\LaravelSdk\DTOs;

class SeoKeywords
{
    public function __construct(
        public readonly array $primary,
        public readonly array $secondary,
        public readonly array $longTail,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            primary: $data['primary'] ?? [],
            secondary: $data['secondary'] ?? [],
            longTail: $data['long_tail'] ?? [],
        );
    }

    /**
     * Get all keywords as a flat array.
     */
    public function all(): array
    {
        return array_merge($this->primary, $this->secondary, $this->longTail);
    }
}
