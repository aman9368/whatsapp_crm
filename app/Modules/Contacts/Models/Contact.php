<?php

namespace App\Modules\Contacts\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'phone_number',
        'is_active',
        'is_opted_out',
        'status',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_opted_out' => 'boolean',
    ];

    /**
     * Get or set status attribute dynamically based on is_active / is_opted_out
     */
    public function getStatusAttribute(): string
    {
        if (array_key_exists('status', $this->attributes) && !empty($this->attributes['status'])) {
            return $this->attributes['status'];
        }

        if ($this->is_opted_out) {
            return 'opted_out';
        }

        return $this->is_active ? 'active' : 'opted_out';
    }

    public function setStatusAttribute(?string $value): void
    {
        $this->attributes['status'] = $value;
        if ($value === 'active') {
            $this->attributes['is_active'] = true;
            $this->attributes['is_opted_out'] = false;
        } elseif ($value === 'opted_out') {
            $this->attributes['is_active'] = false;
            $this->attributes['is_opted_out'] = true;
        }
    }

    public function broadcastLists(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(
            BroadcastList::class,
            'broadcast_list_contacts',
            'contact_id',
            'broadcast_list_id'
        )->withTimestamps();
    }
}
