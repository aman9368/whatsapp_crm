<?php

namespace App\Modules\Meetings\Policies;

use App\Models\User;
use App\Modules\Meetings\Models\Meeting;

class MeetingPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Meeting $meeting): bool
    {
        return $user->business_id === $meeting->business_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Meeting $meeting): bool
    {
        return $user->business_id === $meeting->business_id;
    }

    public function delete(User $user, Meeting $meeting): bool
    {
        return $user->business_id === $meeting->business_id;
    }
}
