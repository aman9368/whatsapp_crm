<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'meta' => [
        'whatsapp_token' => env('META_WHATSAPP_TOKEN'),
        'phone_number_id' => env('META_PHONE_NUMBER_ID'),
        'waba_id' => env('META_WABA_ID'),
        'verify_token' => env('META_VERIFY_TOKEN'),
        'api_version' => env('META_API_VERSION', 'v19.0'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Zoom Server-to-Server OAuth
    |--------------------------------------------------------------------------
    */
    'zoom' => [
        'account_id'     => env('ZOOM_ACCOUNT_ID'),
        'client_id'      => env('ZOOM_CLIENT_ID'),
        'client_secret'  => env('ZOOM_CLIENT_SECRET'),
        'base_url'       => 'https://api.zoom.us/v2',
        'oauth_url'      => 'https://zoom.us/oauth/token',
        'webhook_secret' => env('ZOOM_WEBHOOK_SECRET_TOKEN'),
    ],

];
