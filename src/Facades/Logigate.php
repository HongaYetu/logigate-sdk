<?php

namespace HongaYetu\LogigateSDK\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \HongaYetu\LogigateSDK\Resources\AuthResource auth()
 * @method static \HongaYetu\LogigateSDK\Resources\ClientesResource clientes()
 * @method static \HongaYetu\LogigateSDK\Resources\ProdutosResource produtos()
 * @method static \HongaYetu\LogigateSDK\Resources\ServicosResource servicos()
 * @method static \HongaYetu\LogigateSDK\Resources\FacturasResource facturas()
 * @method static \HongaYetu\LogigateSDK\Resources\EstabelecimentosResource estabelecimentos()
 * @method static \HongaYetu\LogigateSDK\Resources\RelatoriosResource relatorios()
 * @method static \HongaYetu\LogigateSDK\Resources\ProcessosResource processos()
 * @method static \HongaYetu\LogigateSDK\Resources\WebhooksResource webhooks()
 * @method static \HongaYetu\LogigateSDK\Resources\FornecedoresResource fornecedores()
 * @method static \HongaYetu\LogigateSDK\Resources\EstoquesResource estoques()
 * @method static \HongaYetu\LogigateSDK\Resources\MateriasPrimasResource materiasPrimas()
 * @method static \HongaYetu\LogigateSDK\Resources\MovimentacoesResource movimentacoes()
 *
 * @see \HongaYetu\LogigateSDK\LogigateClient
 */
class Logigate extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'logigate';
    }
}
