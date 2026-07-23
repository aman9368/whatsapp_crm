<?php

namespace App\Modules\Meetings\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingWebhook extends Model
{
    protected $table = 'meeting_webhooks';

    protected $fillable = [
        'provider',
        'event_name',
        'provider_event_id',
        'payload_json',
        'processed_at',
        'retry_count',
    ];

    protected $casts = [
        'payload_json' => 'array',
        'processed_at' => 'datetime',
        'retry_count'  => 'integer',
    ];
}
