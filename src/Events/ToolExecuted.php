<?php

namespace Refinder\LaravelSdk\Events;

use Illuminate\Foundation\Events\Dispatchable;

class ToolExecuted
{
    use Dispatchable;

    public function __construct(
        public readonly string $tool,           // "seo"
        public readonly string $executionId,    // UUID
        public readonly int $tokensUsed,
        public readonly int $executionTimeMs,
    ) {}
}
