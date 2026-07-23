<?php

namespace App\Modules\Meetings\Exceptions;

use Exception;

class MeetingNotFoundException extends Exception
{
    public static function forId(int|string $id): self
    {
        return new self("Meeting with ID [{$id}] was not found.");
    }
}
