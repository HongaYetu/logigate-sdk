<?php

namespace HongaYetu\LogigateSDK\Resources;

use HongaYetu\LogigateSDK\LogigateClient;

class ServicosResource
{
    public function __construct(protected LogigateClient $client) {}

    public function listar(array $params = []): array
    {
        return $this->client->get('/facturacao/servicos', $params);
    }

    public function ver(int $id): array
    {
        return $this->client->get("/facturacao/servicos/{$id}");
    }

    public function criar(array $dados): array
    {
        return $this->client->post('/facturacao/servicos', $dados);
    }

    public function actualizar(int $id, array $dados): array
    {
        return $this->client->put("/facturacao/servicos/{$id}", $dados);
    }

    public function eliminar(int $id): array
    {
        return $this->client->delete("/facturacao/servicos/{$id}");
    }
}
