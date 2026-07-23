<?php

namespace App\Modules\Campaign\Models;

use App\Modules\Campaign\Enums\CampaignLogLevel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'level',
        'action',
        'message',
        'payload',
    ];

    protected $casts = [
        'level' => CampaignLogLevel::class,
        'payload' => 'array',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }
}
