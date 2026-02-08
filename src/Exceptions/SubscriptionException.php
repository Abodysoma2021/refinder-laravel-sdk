<?php

namespace Refinder\LaravelSdk\Exceptions;

class SubscriptionException extends RefinderException
{
    public function __construct(string $message, string $errorCode = 'NO_ACTIVE_SUBSCRIPTION')
    {
        parent::__construct($message, $errorCode, 403);
    }
}
