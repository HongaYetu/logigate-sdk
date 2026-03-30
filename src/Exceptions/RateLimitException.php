<?php

namespace HongaYetu\LogigateSDK\Exceptions;

class RateLimitException extends LogigateException
{
    protected ?int $retryAfterSeconds;

    public function __construct(string $message = 'Limite de requisições excedido', ?int $retryAfter = null, ?array $responseBody = null)
    {
        parent::__construct($message, 429, 'LIMITE_REQUISICOES_EXCEDIDO', $responseBody);
        $this->retryAfterSeconds = $retryAfter;
    }

    public function retryAfter(): ?int
    {
        return $this->retryAfterSeconds;
    }
}
