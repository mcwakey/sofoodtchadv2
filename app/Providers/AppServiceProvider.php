<?php

namespace App\Providers;

use App\Services\VersionService;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register VersionService as singleton
        $this->app->singleton(VersionService::class, function ($app) {
            return new VersionService;
        });

        $this->app->singleton(HtmlSanitizerInterface::class, function () {
            $config = (new HtmlSanitizerConfig)
                ->allowSafeElements()
                ->allowRelativeLinks()
                ->allowRelativeMedias()
                ->allowAttribute('class', '*');

            return new HtmlSanitizer($config);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Bind version to config for easy access
        $this->app->booted(function () {
            $versionService = $this->app->make(VersionService::class);
            config(['app.version' => $versionService->getVersion()]);
            config(['app.version_info' => $versionService->getVersionInfo()]);
        });
    }
}
