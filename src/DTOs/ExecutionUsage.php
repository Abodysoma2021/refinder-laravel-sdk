<?php

namespace Refinder\LaravelSdk\DTOs;

class ExecutionUsage
{
    public function __construct(
        public readonly int $inputTokens,
        public readonly int $outputTokens,
        public readonly int $totalTokens,
        public readonly int $executionTimeMs,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            inputTokens: (int) ($data['input_tokens'] ?? 0),
            outputTokens: (int) ($data['output_tokens'] ?? 0),
            totalTokens: (int) ($data['total_tokens'] ?? 0),
            executionTimeMs: (int) ($data['execution_time_ms'] ?? 0),
        );
    }

    public function executionTimeSeconds(): float
    {
        return $this->executionTimeMs / 1000;
    }
}
