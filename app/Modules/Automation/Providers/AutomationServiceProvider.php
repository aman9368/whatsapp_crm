<?php

namespace App\Modules\Automation\Providers;

use App\Modules\Automation\Contracts\WorkflowEngineInterface;
use App\Modules\Automation\Executors\NodeExecutorResolver;
use App\Modules\Automation\Services\WorkflowEngineService;
use App\Modules\Automation\Services\WorkflowValidationService;
use Illuminate\Support\ServiceProvider;

class AutomationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../Config/automation.php',
            'automation'
        );

        // Bind Workflow Engine Interface to Service
        $this->app->singleton(WorkflowEngineInterface::class, WorkflowEngineService::class);
        $this->app->singleton(NodeExecutorResolver::class);
        $this->app->singleton(WorkflowValidationService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');
    }
}
