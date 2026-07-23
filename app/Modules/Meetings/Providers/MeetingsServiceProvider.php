<?php

namespace App\Modules\Meetings\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modules\Meetings\Contracts\MeetingProviderInterface;
use App\Modules\Meetings\Contracts\MeetingRepositoryInterface;
use App\Modules\Meetings\Contracts\MeetingAccountRepositoryInterface;
use App\Modules\Meetings\Repositories\MeetingRepository;
use App\Modules\Meetings\Repositories\MeetingAccountRepository;
use App\Modules\Meetings\Services\ProviderResolver;
use App\Modules\Meetings\Services\MeetingService;
use App\Modules\Meetings\Services\OAuthService;
use App\Modules\Meetings\Services\WebhookService;
use App\Modules\Meetings\Services\SyncService;

class MeetingsServiceProvider extends ServiceProvider
{
    /**
     * Register any module services.
     */
    public function register(): void
    {
        // 1. Merge module configuration
        $this->mergeConfigFrom(
            __DIR__ . '/../Config/meetings.php',
            'meetings'
        );

        // 2. Bind Repositories to Contracts
        $this->app->bind(MeetingRepositoryInterface::class, MeetingRepository::class);
        $this->app->bind(MeetingAccountRepositoryInterface::class, MeetingAccountRepository::class);

        // 3. Register Provider Resolver as Singleton
        $this->app->singleton(ProviderResolver::class, function ($app) {
            return new ProviderResolver();
        });

        // 4. Register Services
        $this->app->singleton(OAuthService::class);
        $this->app->singleton(MeetingService::class);
        $this->app->singleton(WebhookService::class);
        $this->app->singleton(SyncService::class);
    }

    /**
     * Bootstrap any module services.
     */
    public function boot(): void
    {
        // Load web and API routes
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');
    }
}
