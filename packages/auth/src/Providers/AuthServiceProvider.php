<?php

namespace RYTDV\Auth\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;

class AuthServiceProvider extends ServiceProvider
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

        // Cargar rutas
        $this->loadRoutesFrom($packagePath . '/routes/web.php');

        // Cargar vistas
        $this->loadViewsFrom($packagePath . '/resources/views', 'auth');

        // Publicar configuraciones
        if ($this->app->runningInConsole()) {
            $this->publishes([
                $packagePath . '/config/auth.php' => config_path('auth.php'),
            ], 'auth-config');

            $this->publishes([
                $packagePath . '/resources/views' => resource_path('views/vendor/auth'),
            ], 'auth-views');
        }
    }
}
