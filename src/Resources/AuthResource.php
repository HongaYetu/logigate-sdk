<?php

namespace HongaYetu\LogigateSDK\Resources;

use HongaYetu\LogigateSDK\LogigateClient;

class AuthResource
{
    public function __construct(protected LogigateClient $client) {}

    public function verificar(): array
    {
        return $this->client->post('/auth/verificar');
    }
}
