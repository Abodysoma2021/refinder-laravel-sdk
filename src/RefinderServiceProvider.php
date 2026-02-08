<?php

namespace Refinder\LaravelSdk;

use Illuminate\Support\ServiceProvider;

class RefinderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/refinder.php', 'refinder');

        $this->app->singleton(RefinderClient::class, function ($app) {
            $config = $app['config']['refinder'];

            if (empty($config['api_key'])) {
                throw new \RuntimeException(
                    'Refinder API key is not configured. Set REFINDER_API_KEY in your .env file.'
                );
            }

            return new RefinderClient($config);
        });

        $this->app->singleton('refinder', function ($app) {
            return new RefinderManager($app->make(RefinderClient::class));
        });

        $this->app->alias('refinder', RefinderManager::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/refinder.php' => config_path('refinder.php'),
            ], 'refinder-config');
        }
    }

    public function provides(): array
    {
        return ['refinder', RefinderClient::class, RefinderManager::class];
    }
}
