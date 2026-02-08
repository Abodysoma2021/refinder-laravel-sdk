<?php

namespace Refinder\LaravelSdk\DTOs;

class ExecutionModel
{
    public function __construct(
        public readonly string $name,
        public readonly string $provider,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            provider: $data['provider'],
        );
    }
}
