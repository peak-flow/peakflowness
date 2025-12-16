<?php

namespace App\Providers;

use App\Contracts\AiProvider;
use App\Services\Ai\AiService;
use App\Services\Ai\LocalLlmProvider;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(AiProvider::class, function ($app) {
            $provider = config('ai.provider');

            return match ($provider) {
                'local' => new LocalLlmProvider(
                    config('ai.local.url'),
                    config('ai.local.model'),
                ),
                // 'claude' => new ClaudeProvider(...), // Future
                default => throw new \RuntimeException("Unknown AI provider: {$provider}"),
            };
        });

        $this->app->singleton(AiService::class, function ($app) {
            return new AiService($app->make(AiProvider::class));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
