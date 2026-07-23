<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$contact = \App\Modules\Contacts\Models\Contact::find(1);
$whatsAppService = app(\App\Modules\WhatsApp\Services\WhatsAppService::class);

$response = $whatsAppService->sendTemplateMessage(
    $contact->phone_number,
    'zoom_master_class_invitation',
    'en',
    [
        [
            'type' => 'header',
            'parameters' => [
                [
                    'type' => 'image',
                    'image' => [
                        'link' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/22/Zoom_Logo.svg/1024px-Zoom_Logo.svg.png'
                    ]
                ]
            ]
        ],
        [
            'type' => 'body',
            'parameters' => [
                ['type' => 'text', 'text' => 'Amandeep']
            ]
        ]
    ]
);

echo json_encode($response);
