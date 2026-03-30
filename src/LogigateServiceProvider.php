<?php

namespace HongaYetu\LogigateSDK;

use Illuminate\Support\ServiceProvider;

class LogigateServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/logigate-sdk.php', 'logigate-sdk');

        $this->app->singleton(LogigateClient::class, function ($app) {
            $config = $app['config']['logigate-sdk'];

            return new LogigateClient(
                token: $config['token'],
                baseUrl: $config['base_url'],
                timeout: $config['timeout'] ?? 30,
            );
        });

        $this->app->alias(LogigateClient::class, 'logigate');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/logigate-sdk.php' => config_path('logigate-sdk.php'),
        ], 'logigate-sdk-config');
    }
}
