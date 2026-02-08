<?php

namespace Refinder\LaravelSdk\Exceptions;

class ConnectionException extends RefinderException
{
    public function __construct(string $message = 'Unable to connect to Refinder API', string $errorCode = 'CONNECTION_ERROR')
    {
        parent::__construct($message, $errorCode, null);
    }
}
