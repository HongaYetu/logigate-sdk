<?php

namespace HongaYetu\LogigateSDK\Resources;

use HongaYetu\LogigateSDK\LogigateClient;

class ClientesResource
{
    public function __construct(protected LogigateClient $client) {}

    public function listar(array $params = []): array
    {
        return $this->client->get('/facturacao/clientes', $params);
    }

    public function ver(int $id): array
    {
        return $this->client->get("/facturacao/clientes/{$id}");
    }

    public function criar(array $dados): array
    {
        return $this->client->post('/facturacao/clientes', $dados);
    }

    public function actualizar(int $id, array $dados): array
    {
        return $this->client->put("/facturacao/clientes/{$id}", $dados);
    }

    public function eliminar(int $id): array
    {
        return $this->client->delete("/facturacao/clientes/{$id}");
    }
}
