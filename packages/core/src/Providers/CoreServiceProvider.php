<?php

namespace RYTDV\Core\Providers;

use Illuminate\Support\ServiceProvider;

class CoreServiceProvider extends ServiceProvider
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

        // Cargar vistas
        $this->loadViewsFrom($packagePath . '/resources/views', 'core');

        // Publicar configuraciones
        if ($this->app->runningInConsole()) {
            $this->publishes([
                $packagePath . '/config/core.php' => config_path('core.php'),
            ], 'core-config');
        }
    }
}
