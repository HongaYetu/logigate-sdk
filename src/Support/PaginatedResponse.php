<?php

namespace HongaYetu\LogigateSDK\Support;

class PaginatedResponse implements \IteratorAggregate, \Countable
{
    public array $data;

    public int $paginaActual;

    public int $ultimaPagina;

    public int $porPagina;

    public int $total;

    public function __construct(array $response)
    {
        $this->data = $response['data'] ?? [];
        $meta = $response['meta'] ?? [];
        $this->paginaActual = $meta['pagina_actual'] ?? 1;
        $this->ultimaPagina = $meta['ultima_pagina'] ?? 1;
        $this->porPagina = $meta['por_pagina'] ?? count($this->data);
        $this->total = $meta['total'] ?? count($this->data);
    }

    public function temProximaPagina(): bool
    {
        return $this->paginaActual < $this->ultimaPagina;
    }

    public function temPaginaAnterior(): bool
    {
        return $this->paginaActual > 1;
    }

    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->data);
    }

    public function count(): int
    {
        return count($this->data);
    }
}
