<?php

namespace App\Modules\Automation\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Automation\Http\Requests\StoreNodeRequest;
use App\Modules\Automation\Http\Resources\WorkflowNodeResource;
use App\Modules\Automation\Models\AutomationNode;
use App\Modules\Automation\Models\AutomationWorkflow;
use Illuminate\Http\JsonResponse;

class WorkflowNodeController extends Controller
{
    public function store(StoreNodeRequest $request, int $workflowId): JsonResponse
    {
        $workflow = AutomationWorkflow::findOrFail($workflowId);

        $node = $workflow->nodes()->create([
            'type'   => $request->type,
            'label'  => $request->label ?? ucfirst(str_replace('_', ' ', $request->type)),
            'config' => $request->config ?? [],
            'pos_x'  => $request->pos_x ?? 0,
            'pos_y'  => $request->pos_y ?? 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Node created successfully.',
            'data'    => new WorkflowNodeResource($node),
        ], 201);
    }

    public function update(StoreNodeRequest $request, int $workflowId, int $nodeId): JsonResponse
    {
        $node = AutomationNode::where('workflow_id', $workflowId)->findOrFail($nodeId);

        $node->update([
            'type'   => $request->type,
            'label'  => $request->label ?? $node->label,
            'config' => $request->config ?? $node->config,
            'pos_x'  => $request->pos_x ?? $node->pos_x,
            'pos_y'  => $request->pos_y ?? $node->pos_y,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Node updated successfully.',
            'data'    => new WorkflowNodeResource($node),
        ]);
    }

    public function destroy(int $workflowId, int $nodeId): JsonResponse
    {
        $node = AutomationNode::where('workflow_id', $workflowId)->findOrFail($nodeId);
        $node->delete();

        return response()->json([
            'success' => true,
            'message' => 'Node deleted successfully.',
        ]);
    }
}
