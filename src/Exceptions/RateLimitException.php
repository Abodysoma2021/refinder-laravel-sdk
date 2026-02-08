<?php

namespace Refinder\LaravelSdk\Exceptions;

class RateLimitException extends RefinderException
{
    public readonly ?int $limit;
    public readonly ?int $current;

    public function __construct(string $message, string $errorCode = 'DAILY_LIMIT_EXCEEDED', ?int $limit = null, ?int $current = null)
    {
        parent::__construct($message, $errorCode, 429);
        $this->limit = $limit;
        $this->current = $current;
    }
}
