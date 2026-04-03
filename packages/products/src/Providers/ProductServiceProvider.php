<?php

namespace RYTDV\Products\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;

class ProductServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $packagePath = dirname(__DIR__, 2);

        // Rutas deshabilitadas - se usan las rutas de routes/web.php
        // $this->loadRoutesFrom($packagePath . '/routes/web.php');

        // Cargar vistas
        $this->loadViewsFrom($packagePath . '/resources/views', 'products');

        // Cargar migraciones
        $this->loadMigrationsFrom($packagePath . '/database/migrations');

        // Publicar configuraciones
        if ($this->app->runningInConsole()) {
            $this->publishes([
                $packagePath . '/config/products.php' => config_path('products.php'),
            ], 'products-config');

            $this->publishes([
                $packagePath . '/resources/views' => resource_path('views/vendor/products'),
            ], 'products-views');
        }
    }
}
