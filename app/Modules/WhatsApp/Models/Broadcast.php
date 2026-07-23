<?php

namespace App\Modules\WhatsApp\Models;

use Illuminate\Database\Eloquent\Model;

class Broadcast extends Model
{
    protected $fillable = [
        'name',
        'message_template_id',
        'status',
        'total_messages',
        'successfully_sent',
        'failed_messages',
        'scheduled_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function template()
    {
        return $this->belongsTo(WhatsAppTemplate::class, 'message_template_id');
    }
}
