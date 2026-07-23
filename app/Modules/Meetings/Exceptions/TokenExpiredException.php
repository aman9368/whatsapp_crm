<?php

namespace App\Modules\Meetings\Exceptions;

use Exception;

class TokenExpiredException extends Exception
{
    public static function forAccount(int|string $accountId): self
    {
        return new self("OAuth access token for meeting account [{$accountId}] has expired.");
    }
}
