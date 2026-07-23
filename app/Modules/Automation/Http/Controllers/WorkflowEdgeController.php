<?php

namespace App\Modules\Automation\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Automation\Http\Requests\StoreEdgeRequest;
use App\Modules\Automation\Http\Resources\WorkflowEdgeResource;
use App\Modules\Automation\Models\AutomationEdge;
use App\Modules\Automation\Models\AutomationWorkflow;
use Illuminate\Http\JsonResponse;

class WorkflowEdgeController extends Controller
{
    public function store(StoreEdgeRequest $request, int $workflowId): JsonResponse
    {
        $workflow = AutomationWorkflow::findOrFail($workflowId);

        $edge = $workflow->edges()->create([
            'source_node_id'  => $request->source_node_id,
            'target_node_id'  => $request->target_node_id,
            'condition_type'  => $request->condition_type,
            'condition_value' => $request->condition_value ?? [],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Nodes connected successfully.',
            'data'    => new WorkflowEdgeResource($edge),
        ], 201);
    }

    public function destroy(int $workflowId, int $edgeId): JsonResponse
    {
        $edge = AutomationEdge::where('workflow_id', $workflowId)->findOrFail($edgeId);
        $edge->delete();

        return response()->json([
            'success' => true,
            'message' => 'Connection removed successfully.',
        ]);
    }
}
