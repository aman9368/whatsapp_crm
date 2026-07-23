<?php

namespace App\Modules\Automation\Services;

use App\Modules\Automation\Exceptions\InvalidWorkflowException;
use App\Modules\Automation\Models\AutomationWorkflow;

class WorkflowValidationService
{
    /**
     * Validate a workflow graph structure before publishing
     */
    public function validateGraph(AutomationWorkflow $workflow): bool
    {
        $nodes = $workflow->nodes;

        if ($nodes->isEmpty()) {
            throw new InvalidWorkflowException("Workflow '{$workflow->name}' has no nodes.");
        }

        $startNode = $nodes->first(fn ($node) => $node->type->value === 'start');
        if (!$startNode) {
            throw new InvalidWorkflowException("Workflow '{$workflow->name}' must contain a 'Start' node.");
        }

        $endNode = $nodes->first(fn ($node) => $node->type->value === 'end');
        if (!$endNode) {
            throw new InvalidWorkflowException("Workflow '{$workflow->name}' must contain an 'End' node.");
        }

        // Validate resource bindings for nodes that require external IDs
        foreach ($nodes as $node) {
            match ($node->type->value) {
                'send_template' => empty($node->config['template_id']) ? throw new InvalidWorkflowException("Node #{$node->id} (Send Template) is missing 'template_id'.") : null,
                'send_zoom'     => empty($node->config['meeting_id'])  ? throw new InvalidWorkflowException("Node #{$node->id} (Send Zoom) is missing 'meeting_id'.")   : null,
                'payment'       => empty($node->config['product_id'])  ? throw new InvalidWorkflowException("Node #{$node->id} (Payment) is missing 'product_id'.")    : null,
                'email'         => empty($node->config['email_template_id']) ? throw new InvalidWorkflowException("Node #{$node->id} (Email) is missing 'email_template_id'.") : null,
                default         => null,
            };
        }

        return true;
    }
}
