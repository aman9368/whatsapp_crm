<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * A user can have many Zoom accounts (S2S OAuth credentials).
     */
    public function zoomAccounts(): HasMany
    {
        return $this->hasMany(\App\Modules\Zoom\Models\ZoomAccount::class);
    }

    /**
     * A user can create many Zoom meetings.
     */
    public function zoomMeetings(): HasMany
    {
        return $this->hasMany(\App\Modules\Zoom\Models\ZoomMeeting::class, 'created_by');
    }
}
