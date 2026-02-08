<?php

namespace Refinder\LaravelSdk\Exceptions;

class ValidationException extends RefinderException
{
    public readonly ?array $errors;

    public function __construct(string $message, string $errorCode = 'VALIDATION_ERROR', ?array $errors = null)
    {
        parent::__construct($message, $errorCode, 422);
        $this->errors = $errors;
    }
}
