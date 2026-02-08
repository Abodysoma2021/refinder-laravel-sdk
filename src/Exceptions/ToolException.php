<?php

namespace Refinder\LaravelSdk\Exceptions;

class ToolException extends RefinderException
{
    public readonly ?string $executionId;

    public function __construct(string $message, string $errorCode = 'TOOL_ERROR', ?string $executionId = null)
    {
        parent::__construct($message, $errorCode, 502);
        $this->executionId = $executionId;
    }
}
