<?php

namespace HongaYetu\LogigateSDK\Resources;

use HongaYetu\LogigateSDK\LogigateClient;

class FacturasResource
{
    public function __construct(protected LogigateClient $client) {}

    public function listar(array $params = []): array
    {
        return $this->client->get('/facturacao/facturas', $params);
    }

    public function ver(int $id): array
    {
        return $this->client->get("/facturacao/facturas/{$id}");
    }

    public function emitir(array $dados): array
    {
        return $this->client->post('/facturacao/facturas/emitir', $dados);
    }

    public function anular(int $id, array $dados): array
    {
        return $this->client->post("/facturacao/facturas/{$id}/anular", $dados);
    }

    /**
     * Obter PDF em base64 (JSON).
     */
    public function pdf(int $id): array
    {
        return $this->client->get("/facturacao/facturas/{$id}/pdf", ['formato' => 'base64']);
    }

    /**
     * Obter URL directa do PDF para visualização no browser.
     */
    public function pdfUrl(int $id): string
    {
        return $this->client->getBaseUrl() . "/facturacao/facturas/{$id}/pdf";
    }
}
