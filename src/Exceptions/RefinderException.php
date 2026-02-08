<?php

namespace Refinder\LaravelSdk\Exceptions;

use Exception;

class RefinderException extends Exception
{
    public readonly string $errorCode;
    public readonly ?int $httpStatus;

    public function __construct(string $message, string $errorCode = 'UNKNOWN', ?int $httpStatus = null)
    {
        parent::__construct($message);
        $this->errorCode = $errorCode;
        $this->httpStatus = $httpStatus;
    }
}
