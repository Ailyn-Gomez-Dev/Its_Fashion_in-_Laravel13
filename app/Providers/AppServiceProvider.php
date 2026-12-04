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
        // Evita que Application::getNamespace() lea /app/composer.json en Wasmer WASI
        $ref = new \ReflectionProperty($this->app, 'namespace');
        $ref->setValue($this->app, 'App\\');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
