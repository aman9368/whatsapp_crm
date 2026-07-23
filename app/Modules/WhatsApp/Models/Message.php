<?php

namespace App\Modules\WhatsApp\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'contact_id',
        'broadcast_id',
        'whatsapp_template_id',
        'wamid',
        'status',
        'error_reason',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function broadcast()
    {
        return $this->belongsTo(Broadcast::class);
    }

    public function template()
    {
        return $this->belongsTo(WhatsAppTemplate::class, 'whatsapp_template_id');
    }
}