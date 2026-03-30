<?php

namespace HongaYetu\LogigateSDK\Support;

class WebhookValidator
{
    /**
     * Valida a assinatura HMAC-SHA256 de um webhook recebido.
     *
     * @param  string  $payload  O corpo JSON do request recebido
     * @param  string  $signature  O valor do header X-Logigate-Signature
     * @param  string  $secret  O secret do webhook (whsec_...)
     */
    public static function validar(string $payload, string $signature, string $secret): bool
    {
        $expected = hash_hmac('sha256', $payload, $secret);

        return hash_equals($expected, $signature);
    }
}
