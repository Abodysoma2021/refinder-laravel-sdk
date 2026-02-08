<?php

namespace Refinder\LaravelSdk\DTOs;

class UsageDay
{
    public function __construct(
        public readonly string $date,
        public readonly string $tool,
        public readonly int $requestsCount,
        public readonly int $tokensUsed,
        public readonly float $estimatedCost,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            date: $data['date'],
            tool: $data['tool'] ?? 'unknown',
            requestsCount: (int) ($data['requests_count'] ?? 0),
            tokensUsed: (int) ($data['tokens_used'] ?? 0),
            estimatedCost: (float) ($data['estimated_cost'] ?? 0.0),
        );
    }
}
