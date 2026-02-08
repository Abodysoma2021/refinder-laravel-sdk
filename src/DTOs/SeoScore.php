<?php

namespace Refinder\LaravelSdk\DTOs;

class SeoScore
{
    public function __construct(
        public readonly int $overall,
        public readonly int $content,
        public readonly int $keywords,
        public readonly int $structure,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            overall: (int) $data['overall'],
            content: (int) $data['content'],
            keywords: (int) $data['keywords'],
            structure: (int) $data['structure'],
        );
    }

    public function isPassing(): bool
    {
        return $this->overall >= 60;
    }
}
