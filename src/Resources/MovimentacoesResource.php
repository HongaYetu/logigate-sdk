<?php

namespace HongaYetu\LogigateSDK\Resources;

use HongaYetu\LogigateSDK\LogigateClient;

class MovimentacoesResource
{
    public function __construct(protected LogigateClient $client) {}

    public function listar(array $params = []): array
    {
        return $this->client->get('/logistica/movimentacoes', $params);
    }

    public function ver(int $id): array
    {
        return $this->client->get("/logistica/movimentacoes/{$id}");
    }
}
