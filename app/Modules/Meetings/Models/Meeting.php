<?php

namespace App\Modules\Meetings\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Meeting extends Model
{
    use SoftDeletes;

    protected $table = 'meetings';

    protected $fillable = [
        'business_id',
        'meeting_account_id',
        'provider',
        'provider_meeting_id',
        'provider_uuid',
        'topic',
        'agenda',
        'description',
        'password',
        'timezone',
        'start_time',
        'duration',
        'type',
        'join_url',
        'host_url',
        'waiting_room',
        'host_video',
        'participant_video',
        'join_before_host',
        'recording_enabled',
        'status',
        'created_by',
        'updated_by',
        'last_synced_at',
    ];

    protected $casts = [
        'start_time'         => 'datetime',
        'last_synced_at'     => 'datetime',
        'duration'           => 'integer',
        'waiting_room'       => 'boolean',
        'host_video'         => 'boolean',
        'participant_video'  => 'boolean',
        'join_before_host'   => 'boolean',
        'recording_enabled'  => 'boolean',
    ];

    public function account()
    {
        return $this->belongsTo(MeetingAccount::class, 'meeting_account_id');
    }

    public function participants()
    {
        return $this->hasMany(MeetingParticipant::class, 'meeting_id');
    }

    public function logs()
    {
        return $this->hasMany(MeetingLog::class, 'meeting_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
