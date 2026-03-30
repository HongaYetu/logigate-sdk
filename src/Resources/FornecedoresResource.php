<?php

namespace HongaYetu\LogigateSDK\Resources;

use HongaYetu\LogigateSDK\LogigateClient;

class FornecedoresResource
{
    public function __construct(protected LogigateClient $client) {}

    public function listar(array $params = []): array
    {
        return $this->client->get('/logistica/fornecedores', $params);
    }

    public function ver(int $id): array
    {
        return $this->client->get("/logistica/fornecedores/{$id}");
    }

    public function criar(array $dados): array
    {
        return $this->client->post('/logistica/fornecedores', $dados);
    }

    public function actualizar(int $id, array $dados): array
    {
        return $this->client->put("/logistica/fornecedores/{$id}", $dados);
    }

    public function eliminar(int $id): array
    {
        return $this->client->delete("/logistica/fornecedores/{$id}");
    }
}
