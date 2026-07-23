<?php

namespace App\Modules\Meetings\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingParticipant extends Model
{
    protected $table = 'meeting_participants';

    protected $fillable = [
        'meeting_id',
        'name',
        'email',
        'role',
        'join_time',
        'leave_time',
        'duration',
        'attendance_status',
    ];

    protected $casts = [
        'join_time'  => 'datetime',
        'leave_time' => 'datetime',
        'duration'   => 'integer',
    ];

    public function meeting()
    {
        return $this->belongsTo(Meeting::class, 'meeting_id');
    }
}
