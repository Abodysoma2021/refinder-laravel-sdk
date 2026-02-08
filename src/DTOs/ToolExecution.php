<?php

namespace Refinder\LaravelSdk\DTOs;

class ToolExecution
{
    public function __construct(
        public readonly string $id,             // UUID
        public readonly string $tool,           // slug
        public readonly string $status,         // completed, failed, pending, processing
        public readonly array $input,
        public readonly ?SeoOutput $output,     // null if failed
        public readonly ?string $error,         // null if completed
        public readonly ExecutionUsage $usage,
        public readonly ?ExecutionModel $model,
        public readonly string $createdAt,
    ) {}

    public static function fromApiResponse(array $data): self
    {
        return new self(
            id: $data['id'],
            tool: $data['tool'],
            status: $data['status'],
            input: $data['input'] ?? [],
            output: isset($data['output']) ? SeoOutput::fromArray($data['output']) : null,
            error: $data['error'] ?? null,
            usage: ExecutionUsage::fromArray($data['usage'] ?? []),
            model: isset($data['model']) ? ExecutionModel::fromArray($data['model']) : null,
            createdAt: $data['created_at'],
        );
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }
}
