<?php

namespace App\Modules\Meetings\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Meetings\Jobs\ProcessMeetingWebhookJob;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ZoomWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $payload   = $request->all();
        $signature = $request->header('x-zm-signature');
        $timestamp = $request->header('x-zm-request-timestamp');
        $rawBody   = $request->getContent();

        // Handle Zoom Endpoint Validation challenge synchronously
        if (($payload['event'] ?? '') === 'endpoint.url_validation') {
            $plainToken = $payload['payload']['plainToken'] ?? '';
            $secretToken = config('meetings.providers.zoom.webhook_secret');
            $encryptedToken = hash_hmac('sha256', $plainToken, $secretToken);

            return response()->json([
                'plainToken'     => $plainToken,
                'encryptedToken' => $encryptedToken,
            ]);
        }

        // Dispatch async background processing job
        ProcessMeetingWebhookJob::dispatch(
            'zoom',
            $payload,
            $signature,
            $timestamp,
            $rawBody
        );

        return response()->json(['status' => 'webhook_queued'], 200);
    }
}
