<?php

namespace App\Modules\Campaign\Models;

use App\Models\User;
use App\Modules\Campaign\Enums\CampaignStatus;
use App\Modules\Contacts\Models\BroadcastList;
use App\Modules\WhatsApp\Models\WhatsAppTemplate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'business_id',
        'name',
        'description',
        'template_id',
        'status',
        'total_contacts',
        'processed_contacts',
        'successful_contacts',
        'failed_contacts',
        'scheduled_at',
        'started_at',
        'completed_at',
        'created_by',
    ];

    protected $casts = [
        'status'              => CampaignStatus::class,
        'scheduled_at'        => 'datetime',
        'started_at'          => 'datetime',
        'completed_at'        => 'datetime',
        'total_contacts'      => 'integer',
        'processed_contacts'  => 'integer',
        'successful_contacts' => 'integer',
        'failed_contacts'     => 'integer',
    ];

    // ─── Relationships ──────────────────────────────────────────────────────

    public function template(): BelongsTo
    {
        return $this->belongsTo(WhatsAppTemplate::class, 'template_id');
    }

    /**
     * The broadcast lists selected for this campaign (the admin's intent).
     * Stored in campaign_broadcast_lists pivot.
     * This is the "intent" layer — persists across runs and edits.
     */
    public function broadcastLists(): BelongsToMany
    {
        return $this->belongsToMany(
            BroadcastList::class,
            'campaign_broadcast_lists',
            'campaign_id',
            'broadcast_list_id'
        )->withTimestamps();
    }

    /**
     * The deduplicated execution snapshot.
     * Populated by CampaignAudienceBuilder at run-time via SQL DISTINCT INSERT.
     * NOT populated at campaign creation time.
     */
    public function campaignContacts(): HasMany
    {
        return $this->hasMany(CampaignContact::class, 'campaign_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(CampaignLog::class, 'campaign_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ─── Computed Attributes ────────────────────────────────────────────────

    public function getProgressPercentageAttribute(): float
    {
        if ($this->total_contacts === 0) {
            return 0.0;
        }

        return round(($this->processed_contacts / $this->total_contacts) * 100, 2);
    }
}
