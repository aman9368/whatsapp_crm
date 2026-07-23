<?php

namespace App\Modules\WhatsApp\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppTemplateButton extends Model
{
    protected $table = 'whatsapp_template_buttons';

    public $timestamps = false;

    protected $fillable = [
        'template_id',
        'button_type',
        'text',
        'url',
        'phone',
        'payload',
        'sort_order',
    ];

    public function template()
    {
        return $this->belongsTo(WhatsAppTemplate::class, 'template_id');
    }
}
