<?php

namespace App\Modules\Contacts\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modules\Contacts\Contracts\ContactRepositoryInterface;
use App\Modules\Contacts\Repositories\ContactRepository;

class ContactsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../Config/contacts.php',
            'contacts'
        );

        $this->app->bind(
            ContactRepositoryInterface::class,
            ContactRepository::class
        );
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadViewsFrom([
            __DIR__ . '/../Resources/views',
            resource_path('views/contacts'),
            resource_path('views/whatsapp/contacts'),
        ], 'contacts');
    }
}
