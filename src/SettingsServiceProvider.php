<?php

namespace MahmoudAbdelnour\LaravelSettingsManager;

use Illuminate\Support\ServiceProvider;
use MahmoudAbdelnour\LaravelSettingsManager\Commands\ClearSettingsCommand;
use MahmoudAbdelnour\LaravelSettingsManager\Contracts\SettingsRepositoryInterface;
use MahmoudAbdelnour\LaravelSettingsManager\Repositories\DatabaseSettingsRepository;

class SettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/config/settings.php', 'settings');

        $this->app->singleton(SettingsRepositoryInterface::class, function ($app) {
            return new DatabaseSettingsRepository();
        });

        $this->app->singleton('settings', function ($app) {
            return new SettingsManager($app[SettingsRepositoryInterface::class]);
        });
    }

    public function boot(): void
    {
        
        $this->loadMigrationsFrom(__DIR__ . '/database/migrations');

        $this->publishes([
            __DIR__ . '/config/settings.php' => config_path('settings.php'),
        ], 'settings-config');

        $this->publishes([
            __DIR__ . '/database/migrations' => database_path('migrations'),
        ], 'settings-migrations');

        if ($this->app->runningInConsole()) {
            $this->commands([
                ClearSettingsCommand::class,
            ]);
        }
    }
}