<?php

namespace App\Modules\WhatsApp\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppTemplateComponent extends Model
{
    protected $table = 'whatsapp_template_components';

    public $timestamps = false;

    protected $fillable = [
        'template_id',
        'type',
        'format',
        'text',
        'example_json',
        'sort_order',
        'created_at',
    ];

    protected $casts = [
        'example_json' => 'array',
        'created_at'   => 'datetime',
    ];

    public function template()
    {
        return $this->belongsTo(WhatsAppTemplate::class, 'template_id');
    }
}
