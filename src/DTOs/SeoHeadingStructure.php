<?php

namespace Refinder\LaravelSdk\DTOs;

class SeoHeadingStructure
{
    public function __construct(
        public readonly string $suggestedH1,
        public readonly array $suggestedH2s,
        public readonly array $suggestedH3s,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            suggestedH1: $data['suggested_h1'],
            suggestedH2s: $data['suggested_h2s'] ?? [],
            suggestedH3s: $data['suggested_h3s'] ?? [],
        );
    }
}
