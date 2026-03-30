<?php

namespace HongaYetu\LogigateSDK\Exceptions;

class ValidationException extends LogigateException
{
    protected array $errors;

    public function __construct(string $message, array $errors = [], ?array $responseBody = null)
    {
        parent::__construct($message, 422, 'VALIDATION_ERROR', $responseBody);
        $this->errors = $errors;
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
