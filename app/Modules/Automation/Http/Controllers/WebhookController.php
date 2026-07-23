<?php

namespace App\Modules\Automation\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Automation\Contracts\WorkflowEngineInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function __construct(protected WorkflowEngineInterface $engine) {}

    /**
     * Handle incoming webhooks from Meta, Payments, or Zoom
     */
    public function handle(Request $request, string $provider): JsonResponse
    {
        $request->validate([
            'trigger_type' => ['required', 'string'],
            'identifier'   => ['required'], // contact_id or phone_number
        ]);

        $triggerType = $request->input('trigger_type'); // e.g. 'accept', 'reject', 'payment_success'
        $identifier  = $request->input('identifier');
        $payload     = $request->except(['trigger_type', 'identifier']);

        $processed = $this->engine->handleWebhookTrigger($triggerType, $identifier, $payload);

        return response()->json([
            'success' => true,
            'message' => "Webhook processed. Advanced {$processed} execution(s).",
            'processed_count' => $processed,
        ]);
    }
}
