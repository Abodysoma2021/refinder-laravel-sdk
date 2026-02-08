<?php

namespace Refinder\LaravelSdk\DTOs;

class SubscriptionPlan
{
    public function __construct(
        public readonly string $name,
        public readonly string $slug,
        public readonly int $maxRequestsPerMonth,
        public readonly int $maxRequestsPerDay,
        public readonly array $features,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            slug: $data['slug'],
            maxRequestsPerMonth: (int) ($data['max_requests_per_month'] ?? 0),
            maxRequestsPerDay: (int) ($data['max_requests_per_day'] ?? 0),
            features: $data['features'] ?? [],
        );
    }
}
