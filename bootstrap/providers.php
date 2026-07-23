<?php

use App\Providers\AppServiceProvider;
use App\Modules\Meetings\Providers\MeetingsServiceProvider;
use App\Modules\WhatsApp\Providers\WhatsAppServiceProvider;
use App\Modules\Contacts\Providers\ContactsServiceProvider;
use App\Modules\Campaign\Providers\CampaignServiceProvider;
use App\Modules\Automation\Providers\AutomationServiceProvider;

return [
    AppServiceProvider::class,
    MeetingsServiceProvider::class,
    WhatsAppServiceProvider::class,
    ContactsServiceProvider::class,
    CampaignServiceProvider::class,
    AutomationServiceProvider::class,
];
