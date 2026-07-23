<?php

namespace App\Modules\Contacts\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BroadcastList extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'created_by',
    ];

    public function contacts(): BelongsToMany
    {
        return $this->belongsToMany(
            Contact::class,
            'broadcast_list_contacts',
            'broadcast_list_id',
            'contact_id'
        )->withTimestamps();
    }
}
