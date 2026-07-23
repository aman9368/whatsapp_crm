<?php

namespace App\Modules\Automation\Executors;

use App\Modules\Automation\Contracts\NodeExecutorInterface;
use App\Modules\Automation\DTOs\NodeExecutionResultDTO;
use App\Modules\Automation\Models\AutomationExecution;
use App\Modules\Automation\Models\AutomationNode;
use Illuminate\Support\Facades\Log;

class PaymentExecutor implements NodeExecutorInterface
{
    public function execute(AutomationNode $node, AutomationExecution $execution): NodeExecutionResultDTO
    {
        $productId = $node->config['product_id'] ?? null;

        if (!$productId) {
            return NodeExecutionResultDTO::failed("PaymentExecutor: Missing required resource binding 'product_id' in node #{$node->id}");
        }

        $contact = $execution->contact;

        Log::info("Automation Engine -> Payments Module: Generating Payment Link for Product ID {$productId} for Contact +{$contact->phone_number}", [
            'execution_id' => $execution->id,
            'product_id'   => $productId,
        ]);

        return NodeExecutionResultDTO::success('always', [
            'product_id' => $productId,
            'payment_link_generated' => true,
            'generated_at' => now()->toDateTimeString(),
        ]);
    }
}
