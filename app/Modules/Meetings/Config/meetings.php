<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Meeting Provider
    |--------------------------------------------------------------------------
    |
    | Supported: "zoom", "google_meet", "teams", "webex"
    |
    */
    'default' => env('DEFAULT_MEETING_PROVIDER', 'zoom'),

    /*
    |--------------------------------------------------------------------------
    | Registered Providers & Configurations
    |--------------------------------------------------------------------------
    */
    'providers' => [
        'zoom' => [
            'name'          => 'Zoom Meetings',
            'class'         => \App\Modules\Meetings\Providers\Zoom\ZoomProvider::class,
            'account_id'    => env('ZOOM_ACCOUNT_ID', ''),
            'client_id'     => env('ZOOM_CLIENT_ID', ''),
            'client_secret' => env('ZOOM_CLIENT_SECRET', ''),
            'redirect_uri'  => env('ZOOM_REDIRECT_URI', env('APP_URL') . '/zoom/oauth/callback'),
            'authorize_url' => 'https://zoom.us/oauth/authorize',
            'token_url'     => 'https://zoom.us/oauth/token',
            'api_base_url'  => 'https://api.zoom.us/v2',
            'webhook_secret'=> env('ZOOM_WEBHOOK_SECRET_TOKEN', ''),
        ],

        'google_meet' => [
            'name'          => 'Google Meet',
            'class'         => null, // Future provider implementation
            'client_id'     => env('GOOGLE_MEET_CLIENT_ID', ''),
            'client_secret' => env('GOOGLE_MEET_CLIENT_SECRET', ''),
        ],

        'teams' => [
            'name'          => 'Microsoft Teams',
            'class'         => null, // Future provider implementation
            'client_id'     => env('TEAMS_CLIENT_ID', ''),
            'client_secret' => env('TEAMS_CLIENT_SECRET', ''),
        ],

        'webex' => [
            'name'          => 'Cisco Webex',
            'class'         => null, // Future provider implementation
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Meeting Defaults
    |--------------------------------------------------------------------------
    */
    'defaults' => [
        'duration'        => 30, // minutes
        'timezone'        => 'UTC',
        'waiting_room'    => true,
        'host_video'      => true,
        'participant_video' => true,
        'join_before_host' => false,
        'recording_enabled' => false,
    ],
];
