<?php

namespace App\Modules\WhatsApp\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppTemplate extends Model
{
    protected $table = 'whatsapp_templates';

    protected $fillable = [
        'meta_template_id',
        'meta_business_id',
        'name',
        'language',
        'category',
        'sub_category',
        'parameter_format',
        'status',
        'disable_ios_autofill',
        'is_primary_device_delivery_only',
        'synced_at',
    ];

    protected $casts = [
        'disable_ios_autofill' => 'boolean',
        'is_primary_device_delivery_only' => 'boolean',
        'synced_at' => 'datetime',
    ];

    public function components()
    {
        return $this->hasMany(WhatsAppTemplateComponent::class, 'template_id')->orderBy('sort_order');
    }

    public function buttons()
    {
        return $this->hasMany(WhatsAppTemplateButton::class, 'template_id')->orderBy('sort_order');
    }
}
