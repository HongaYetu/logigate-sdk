<?php

namespace HongaYetu\LogigateSDK\Resources;

use HongaYetu\LogigateSDK\LogigateClient;

class EstoquesResource
{
    public function __construct(protected LogigateClient $client) {}

    public function listar(array $params = []): array
    {
        return $this->client->get('/logistica/estoques', $params);
    }

    public function ver(int $id): array
    {
        return $this->client->get("/logistica/estoques/{$id}");
    }

    public function criar(array $dados): array
    {
        return $this->client->post('/logistica/estoques', $dados);
    }

    public function actualizar(int $id, array $dados): array
    {
        return $this->client->put("/logistica/estoques/{$id}", $dados);
    }

    public function eliminar(int $id): array
    {
        return $this->client->delete("/logistica/estoques/{$id}");
    }
}
