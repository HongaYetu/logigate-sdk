<?php

namespace HongaYetu\LogigateSDK\Exceptions;

class LogigateException extends \Exception
{
    protected ?string $codigoErro;

    protected ?array $responseBody;

    public function __construct(string $message = '', int $code = 0, ?string $codigoErro = null, ?array $responseBody = null, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->codigoErro = $codigoErro;
        $this->responseBody = $responseBody;
    }

    public function getCodigoErro(): ?string
    {
        return $this->codigoErro;
    }

    public function getResponseBody(): ?array
    {
        return $this->responseBody;
    }
}
