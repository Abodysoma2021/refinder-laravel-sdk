<?php

namespace Refinder\LaravelSdk\Events;

use Illuminate\Foundation\Events\Dispatchable;

class RateLimitApproaching
{
    use Dispatchable;

    public function __construct(
        public readonly string $limitType,      // "daily" or "monthly"
        public readonly int $limit,
        public readonly int $current,
        public readonly float $percentageUsed,
    ) {}
}
