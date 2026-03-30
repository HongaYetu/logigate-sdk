<?php

namespace HongaYetu\LogigateSDK\Resources;

use HongaYetu\LogigateSDK\LogigateClient;

class MateriasPrimasResource
{
    public function __construct(protected LogigateClient $client) {}

    public function listar(array $params = []): array
    {
        return $this->client->get('/logistica/materias-primas', $params);
    }

    public function ver(int $id): array
    {
        return $this->client->get("/logistica/materias-primas/{$id}");
    }

    public function criar(array $dados): array
    {
        return $this->client->post('/logistica/materias-primas', $dados);
    }

    public function actualizar(int $id, array $dados): array
    {
        return $this->client->put("/logistica/materias-primas/{$id}", $dados);
    }

    public function eliminar(int $id): array
    {
        return $this->client->delete("/logistica/materias-primas/{$id}");
    }
}
