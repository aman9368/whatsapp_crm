<?php

namespace App\Modules\Meetings\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingLog extends Model
{
    protected $table = 'meeting_logs';

    public $timestamps = false; // Uses created_at timestamp default

    protected $fillable = [
        'meeting_id',
        'business_id',
        'provider',
        'action',
        'request',
        'response',
        'status_code',
        'duration_ms',
        'error_message',
        'created_at',
    ];

    protected $casts = [
        'request'     => 'array',
        'response'    => 'array',
        'status_code' => 'integer',
        'duration_ms' => 'integer',
        'created_at'  => 'datetime',
    ];

    public function meeting()
    {
        return $this->belongsTo(Meeting::class, 'meeting_id');
    }
}
