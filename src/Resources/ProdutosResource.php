<?php

namespace HongaYetu\LogigateSDK\Resources;

use HongaYetu\LogigateSDK\LogigateClient;

class ProdutosResource
{
    public function __construct(protected LogigateClient $client) {}

    public function listar(array $params = []): array
    {
        return $this->client->get('/facturacao/produtos', $params);
    }

    public function ver(int $id): array
    {
        return $this->client->get("/facturacao/produtos/{$id}");
    }

    public function criar(array $dados): array
    {
        return $this->client->post('/facturacao/produtos', $dados);
    }

    public function actualizar(int $id, array $dados): array
    {
        return $this->client->put("/facturacao/produtos/{$id}", $dados);
    }

    public function eliminar(int $id): array
    {
        return $this->client->delete("/facturacao/produtos/{$id}");
    }
}
