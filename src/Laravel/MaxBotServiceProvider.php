<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Laravel;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use AntonBezman\MaxBot\Api;
use AntonBezman\MaxBot\Client\GuzzleHttpTransporter;
use AntonBezman\MaxBot\Config\ClientConfig;
use AntonBezman\MaxBot\Http\RawApi;

/**
 * Registers SDK services with the Laravel container.
 *
 * Bindings are intentionally explicit (no default facades).
 */
final class MaxBotServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/max-bot.php', 'max-bot');

        $this->app->singleton(ClientConfig::class, function (Application $app): ClientConfig {
            /** @var array{token?: string, base_url?: string} $cfg */
            $cfg = $app['config']->get('max-bot', []);

            $token = (string) ($cfg['token'] ?? '');
            $base = (string) ($cfg['base_url'] ?? ClientConfig::DEFAULT_BASE_URL);

            return new ClientConfig($token, $base);
        });

        $this->app->singleton(RawApi::class, function (Application $app): RawApi {
            $config = $app->make(ClientConfig::class);

            return new RawApi(GuzzleHttpTransporter::create($config));
        });

        $this->app->singleton(Api::class, function (Application $app): Api {
            return new Api($app->make(RawApi::class));
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../config/max-bot.php' => config_path('max-bot.php'),
            ], 'max-bot-config');
        }
    }
}
