<?php

namespace App\Modules\Meetings\Helpers;

class MeetingHelper
{
    public static function formatDuration(int $minutes): string
    {
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;

        if ($hours > 0) {
            return "{$hours}h " . ($mins > 0 ? "{$mins}m" : "");
        }

        return "{$mins} mins";
    }

    public static function sanitizeLogPayload(array $payload): array
    {
        $sensitiveKeys = ['access_token', 'refresh_token', 'password', 'secret', 'client_secret'];

        array_walk_recursive($payload, function (&$value, $key) use ($sensitiveKeys) {
            if (in_array(strtolower($key), $sensitiveKeys, true)) {
                $value = '********';
            }
        });

        return $payload;
    }
}
