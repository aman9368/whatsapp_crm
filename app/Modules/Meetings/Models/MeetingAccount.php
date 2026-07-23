<?php

namespace App\Modules\Meetings\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class MeetingAccount extends Model
{
    protected $table = 'meeting_accounts';

    protected $fillable = [
        'business_id',
        'provider',
        'provider_account_id',
        'email',
        'display_name',
        'access_token',
        'refresh_token',
        'token_expires_at',
        'status',
        'last_synced_at',
        'created_by',
    ];

    protected $casts = [
        'access_token'     => 'encrypted',
        'refresh_token'    => 'encrypted',
        'token_expires_at' => 'datetime',
        'last_synced_at'   => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function meetings()
    {
        return $this->hasMany(Meeting::class, 'meeting_account_id');
    }

    public function isExpired(): bool
    {
        if (!$this->token_expires_at) {
            return false;
        }

        return $this->token_expires_at->isPast();
    }
}
