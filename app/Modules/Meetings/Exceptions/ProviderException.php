<?php

namespace App\Modules\Meetings\Exceptions;

use Exception;

class ProviderException extends Exception
{
    public static function unsupported(string $provider): self
    {
        return new self("Meeting provider [{$provider}] is not supported or misconfigured.");
    }
}
