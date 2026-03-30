<?php

namespace HongaYetu\LogigateSDK\Resources;

use HongaYetu\LogigateSDK\LogigateClient;

class RelatoriosResource
{
    public function __construct(protected LogigateClient $client) {}

    public function facturas(array $params = []): array
    {
        return $this->client->get('/facturacao/relatorios/facturas', $params);
    }

    public function clientes(array $params = []): array
    {
        return $this->client->get('/facturacao/relatorios/clientes', $params);
    }

    public function produtos(array $params = []): array
    {
        return $this->client->get('/facturacao/relatorios/produtos', $params);
    }

    public function servicos(array $params = []): array
    {
        return $this->client->get('/facturacao/relatorios/servicos', $params);
    }

    public function documentosEmitidos(array $params = []): array
    {
        return $this->client->get('/facturacao/relatorios/documentos-emitidos', $params);
    }

    public function detalhado(array $params = []): array
    {
        return $this->client->get('/facturacao/relatorios/detalhado', $params);
    }

    public function produtosMovimentos(array $params = []): array
    {
        return $this->client->get('/facturacao/relatorios/produtos-movimentos', $params);
    }
}
