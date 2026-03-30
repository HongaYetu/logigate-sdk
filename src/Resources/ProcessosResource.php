<?php

namespace HongaYetu\LogigateSDK\Resources;

use HongaYetu\LogigateSDK\LogigateClient;

class ProcessosResource
{
    public function __construct(protected LogigateClient $client) {}

    public function listar(array $params = []): array
    {
        return $this->client->get('/processos', $params);
    }

    public function ver(int $id): array
    {
        return $this->client->get("/processos/{$id}");
    }

    public function download(int $id, string $formato = 'link'): array
    {
        return $this->client->get("/processos/{$id}/download", ['formato' => $formato]);
    }
}
