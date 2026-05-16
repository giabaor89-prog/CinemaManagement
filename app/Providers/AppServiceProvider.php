<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register DbContextBuilder as singleton
        $this->app->singleton(\App\Services\Chat\DbContextBuilder::class);

        // Register LocalAiLayer with DbContextBuilder dependency
        $this->app->singleton(\App\Services\Chat\LocalAiLayer::class, function () {
            return new \App\Services\Chat\LocalAiLayer(
                $this->app->make(\App\Services\Chat\DbContextBuilder::class)
            );
        });

        // Register ChatPipeline with DbContextBuilder and LocalAiLayer dependencies
        $this->app->singleton(\App\Services\Chat\ChatPipeline::class, function () {
            return new \App\Services\Chat\ChatPipeline(
                $this->app->make(\App\Services\Chat\DbContextBuilder::class),
                $this->app->make(\App\Services\Chat\LocalAiLayer::class)
            );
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
