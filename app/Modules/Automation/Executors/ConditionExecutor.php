<?php

namespace App\Modules\Automation\Executors;

use App\Modules\Automation\Contracts\NodeExecutorInterface;
use App\Modules\Automation\DTOs\NodeExecutionResultDTO;
use App\Modules\Automation\Models\AutomationExecution;
use App\Modules\Automation\Models\AutomationNode;

class ConditionExecutor implements NodeExecutorInterface
{
    public function execute(AutomationNode $node, AutomationExecution $execution): NodeExecutionResultDTO
    {
        $context = $execution->context_data ?? [];
        $conditionKey = $node->config['condition_key'] ?? 'last_user_action';
        $actualValue = $context[$conditionKey] ?? null;

        $targetValue = $node->config['expected_value'] ?? 'accept';

        $matchedCondition = ($actualValue === $targetValue) ? ($node->config['true_branch'] ?? 'accept') : ($node->config['false_branch'] ?? 'reject');

        return NodeExecutionResultDTO::success($matchedCondition, [
            'evaluated_key' => $conditionKey,
            'actual_value' => $actualValue,
            'matched_branch' => $matchedCondition,
        ]);
    }
}
