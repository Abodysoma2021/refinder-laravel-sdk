<?php

namespace Refinder\LaravelSdk\DTOs;

class PlatformInfo
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $slug,
        public readonly ?string $website,
        public readonly ?string $description,
        public readonly bool $isActive,
        public readonly ?array $subscription,
        public readonly string $createdAt,
    ) {}

    public static function fromApiResponse(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            name: $data['name'],
            slug: $data['slug'],
            website: $data['website'] ?? null,
            description: $data['description'] ?? null,
            isActive: (bool) ($data['is_active'] ?? true),
            subscription: $data['subscription'] ?? null,
            createdAt: $data['created_at'],
        );
    }
}
