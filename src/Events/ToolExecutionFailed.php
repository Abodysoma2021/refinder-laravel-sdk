<?php

namespace Refinder\LaravelSdk\Events;

use Illuminate\Foundation\Events\Dispatchable;

class ToolExecutionFailed
{
    use Dispatchable;

    public function __construct(
        public readonly string $tool,
        public readonly string $errorCode,
        public readonly string $errorMessage,
        public readonly ?string $executionId,
    ) {}
}
