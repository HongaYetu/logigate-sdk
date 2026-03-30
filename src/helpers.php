<?php

if (! function_exists('logigate')) {
    /**
     * Obtém a instância do LogigateClient.
     * Funciona apenas em contexto Laravel.
     */
    function logigate(): \HongaYetu\LogigateSDK\LogigateClient
    {
        return app('logigate');
    }
}
