<?php

namespace Refinder\LaravelSdk\DTOs;

class UsageSummary
{
    public function __construct(
        public readonly int $totalRequests,
        public readonly int $totalTokens,
        public readonly float $totalCost,
        public readonly string $periodFrom,
        public readonly string $periodTo,
        public readonly array $daily,  // array of UsageDay
    ) {}

    public static function fromApiResponse(array $data): self
    {
        $summary = $data['summary'];

        return new self(
            totalRequests: (int) ($summary['total_requests'] ?? 0),
            totalTokens: (int) ($summary['total_tokens'] ?? 0),
            totalCost: (float) ($summary['total_cost'] ?? 0.0),
            periodFrom: $summary['period']['from'] ?? '',
            periodTo: $summary['period']['to'] ?? '',
            daily: array_map(
                fn ($d) => UsageDay::fromArray($d),
                $data['daily'] ?? []
            ),
        );
    }
}
