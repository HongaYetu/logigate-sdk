<?php

namespace HongaYetu\LogigateSDK\Resources;

use HongaYetu\LogigateSDK\LogigateClient;

class WebhooksResource
{
    public function __construct(protected LogigateClient $client) {}

    public function listar(): array
    {
        return $this->client->get('/webhooks');
    }

    public function criar(array $dados): array
    {
        return $this->client->post('/webhooks', $dados);
    }

    public function actualizar(int $id, array $dados): array
    {
        return $this->client->put("/webhooks/{$id}", $dados);
    }

    public function eliminar(int $id): array
    {
        return $this->client->delete("/webhooks/{$id}");
    }

    public function testar(int $id): array
    {
        return $this->client->post("/webhooks/{$id}/testar");
    }

    public function entregas(int $id, array $params = []): array
    {
        return $this->client->get("/webhooks/{$id}/entregas", $params);
    }
}
