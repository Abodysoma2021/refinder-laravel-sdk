<?php

namespace Refinder\LaravelSdk\DTOs;

class PaginatedResult
{
    public function __construct(
        public readonly array $items,        // array of ToolExecution
        public readonly int $currentPage,
        public readonly int $lastPage,
        public readonly int $perPage,
        public readonly int $total,
    ) {}

    public static function fromApiResponse(array $response): self
    {
        $meta = $response['meta'] ?? [];

        return new self(
            items: array_map(
                fn ($item) => ToolExecution::fromApiResponse($item),
                $response['data'] ?? []
            ),
            currentPage: (int) ($meta['current_page'] ?? 1),
            lastPage: (int) ($meta['last_page'] ?? 1),
            perPage: (int) ($meta['per_page'] ?? 20),
            total: (int) ($meta['total'] ?? 0),
        );
    }

    public function hasMorePages(): bool
    {
        return $this->currentPage < $this->lastPage;
    }
}
