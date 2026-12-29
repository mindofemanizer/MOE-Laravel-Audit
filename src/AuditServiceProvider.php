<?php

declare(strict_types=1);

namespace Moe\Audit;

use Illuminate\Support\ServiceProvider;
use Moe\Audit\Console\PruneAuditLogsCommand;

class AuditServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/moe-audit.php', 'moe-audit');
        $this->app->singleton(AuditLogger::class);
    }

    public function boot(): void
    {
        if (config('moe-audit.load_migrations', true)) {
            $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        }

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/moe-audit.php' => config_path('moe-audit.php'),
            ], 'moe-audit-config');

            $this->publishes([
                __DIR__ . '/../database/migrations' => database_path('migrations'),
            ], 'moe-audit-migrations');

            $this->commands([
                PruneAuditLogsCommand::class,
            ]);
        }
    }
}
