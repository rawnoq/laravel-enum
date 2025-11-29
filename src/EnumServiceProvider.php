<?php

namespace Rawnoq\Enum;

use Illuminate\Support\ServiceProvider;

class EnumServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/enum.php',
            'enum'
        );

        $this->app->singleton('enum.helper', function () {
            return new \Rawnoq\Enum\Helpers\EnumHelper;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/enum.php' => config_path('enum.php'),
        ], 'enum-config');
    }
}

