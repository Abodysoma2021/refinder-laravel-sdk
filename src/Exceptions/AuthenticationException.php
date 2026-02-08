<?php

namespace Refinder\LaravelSdk\Exceptions;

class AuthenticationException extends RefinderException
{
    public function __construct(string $message, string $errorCode = 'INVALID_API_KEY')
    {
        parent::__construct($message, $errorCode, 401);
    }
}
