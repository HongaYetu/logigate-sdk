<?php

namespace HongaYetu\LogigateSDK;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use HongaYetu\LogigateSDK\Exceptions\AuthenticationException;
use HongaYetu\LogigateSDK\Exceptions\LogigateException;
use HongaYetu\LogigateSDK\Exceptions\RateLimitException;
use HongaYetu\LogigateSDK\Exceptions\ValidationException;
use HongaYetu\LogigateSDK\Resources\AuthResource;
use HongaYetu\LogigateSDK\Resources\ClientesResource;
use HongaYetu\LogigateSDK\Resources\EstabelecimentosResource;
use HongaYetu\LogigateSDK\Resources\EstoquesResource;
use HongaYetu\LogigateSDK\Resources\FacturasResource;
use HongaYetu\LogigateSDK\Resources\FornecedoresResource;
use HongaYetu\LogigateSDK\Resources\MateriasPrimasResource;
use HongaYetu\LogigateSDK\Resources\MovimentacoesResource;
use HongaYetu\LogigateSDK\Resources\ProcessosResource;
use HongaYetu\LogigateSDK\Resources\ProdutosResource;
use HongaYetu\LogigateSDK\Resources\RelatoriosResource;
use HongaYetu\LogigateSDK\Resources\ServicosResource;
use HongaYetu\LogigateSDK\Resources\WebhooksResource;

class LogigateClient
{
    protected Client $http;

    protected string $token;

    protected string $baseUrl;

    public function __construct(string $token, string $baseUrl = 'https://api.honga.com/logigate/v1', int $timeout = 30)
    {
        $this->token = $token;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->http = new Client([
            'base_uri' => rtrim($this->baseUrl, '/') . '/',
            'timeout' => $timeout,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->token,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    public function get(string $path, array $query = []): array
    {
        return $this->request('GET', $path, ['query' => $query]);
    }

    public function post(string $path, array $data = []): array
    {
        return $this->request('POST', $path, ['json' => $data]);
    }

    public function put(string $path, array $data = []): array
    {
        return $this->request('PUT', $path, ['json' => $data]);
    }

    public function delete(string $path): array
    {
        return $this->request('DELETE', $path);
    }

    protected function request(string $method, string $path, array $options = []): array
    {
        $path = ltrim($path, '/');

        try {
            $response = $this->http->request($method, $path, $options);
            $body = json_decode($response->getBody()->getContents(), true) ?? [];

            return $body;
        } catch (ClientException $e) {
            $this->handleClientError($e);
        } catch (ServerException $e) {
            $body = json_decode($e->getResponse()->getBody()->getContents(), true) ?? [];
            throw new LogigateException(
                $body['texto'] ?? 'Erro interno do servidor',
                $e->getResponse()->getStatusCode(),
                $body['codigo_erro'] ?? null,
                $body
            );
        }

        return [];
    }

    protected function handleClientError(ClientException $e): never
    {
        $status = $e->getResponse()->getStatusCode();
        $body = json_decode($e->getResponse()->getBody()->getContents(), true) ?? [];
        $texto = $body['texto'] ?? $e->getMessage();
        $codigoErro = $body['codigo_erro'] ?? null;

        if ($status === 401) {
            throw new AuthenticationException($texto, $status, $codigoErro, $body);
        }

        if ($status === 422) {
            $errors = $body['errors'] ?? [];
            throw new ValidationException($texto, $errors, $body);
        }

        if ($status === 429) {
            $retryAfter = $e->getResponse()->getHeaderLine('Retry-After') ?: null;
            throw new RateLimitException($texto, $retryAfter ? (int) $retryAfter : null, $body);
        }

        throw new LogigateException($texto, $status, $codigoErro, $body);
    }

    // --- Resource accessors ---

    public function auth(): AuthResource
    {
        return new AuthResource($this);
    }

    public function clientes(): ClientesResource
    {
        return new ClientesResource($this);
    }

    public function produtos(): ProdutosResource
    {
        return new ProdutosResource($this);
    }

    public function servicos(): ServicosResource
    {
        return new ServicosResource($this);
    }

    public function facturas(): FacturasResource
    {
        return new FacturasResource($this);
    }

    public function estabelecimentos(): EstabelecimentosResource
    {
        return new EstabelecimentosResource($this);
    }

    public function relatorios(): RelatoriosResource
    {
        return new RelatoriosResource($this);
    }

    public function processos(): ProcessosResource
    {
        return new ProcessosResource($this);
    }

    public function webhooks(): WebhooksResource
    {
        return new WebhooksResource($this);
    }

    public function fornecedores(): FornecedoresResource
    {
        return new FornecedoresResource($this);
    }

    public function estoques(): EstoquesResource
    {
        return new EstoquesResource($this);
    }

    public function materiasPrimas(): MateriasPrimasResource
    {
        return new MateriasPrimasResource($this);
    }

    public function movimentacoes(): MovimentacoesResource
    {
        return new MovimentacoesResource($this);
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }
}
