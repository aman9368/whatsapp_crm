<?php

namespace App\Modules\WhatsApp\Models;

use App\Modules\Zoom\Models\ZoomMeeting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeetingInvitation extends Model
{
    protected $fillable = [
        'contact_id',
        'zoom_meeting_id',
        'wamid',
        'status', // pending, accepted, declined
    ];

    /**
     * Get the contact that was invited.
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    /**
     * Get the meeting the contact was invited to.
     */
    public function zoomMeeting(): BelongsTo
    {
        return $this->belongsTo(ZoomMeeting::class);
    }
}
