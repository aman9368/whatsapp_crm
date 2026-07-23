<?php

namespace App\Modules\Automation\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Automation\Enums\WorkflowStatus;
use App\Modules\Automation\Http\Requests\StoreWorkflowRequest;
use App\Modules\Automation\Http\Requests\UpdateWorkflowRequest;
use App\Modules\Automation\Http\Resources\WorkflowResource;
use App\Modules\Automation\Jobs\StartWorkflowForContactsBatchJob;
use App\Modules\Automation\Models\AutomationWorkflow;
use App\Modules\Automation\Services\WorkflowValidationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkflowController extends Controller
{
    public function __construct(protected WorkflowValidationService $validator) {}

    public function index(): JsonResponse
    {
        $workflows = AutomationWorkflow::withCount(['nodes', 'executions'])->latest()->paginate(15);
        return response()->json([
            'success' => true,
            'data' => WorkflowResource::collection($workflows),
            'meta' => [
                'current_page' => $workflows->currentPage(),
                'last_page'    => $workflows->lastPage(),
                'total'        => $workflows->total(),
            ]
        ]);
    }

    public function store(StoreWorkflowRequest $request): JsonResponse
    {
        $workflow = AutomationWorkflow::create([
            'name'        => $request->name,
            'description' => $request->description,
            'status'      => WorkflowStatus::DRAFT->value,
            'created_by'  => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Workflow created successfully.',
            'data'    => new WorkflowResource($workflow),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $workflow = AutomationWorkflow::with(['nodes', 'edges'])->findOrFail($id);
        return response()->json([
            'success' => true,
            'data'    => new WorkflowResource($workflow),
        ]);
    }

    public function update(UpdateWorkflowRequest $request, int $id): JsonResponse
    {
        $workflow = AutomationWorkflow::findOrFail($id);
        $workflow->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Workflow updated successfully.',
            'data'    => new WorkflowResource($workflow),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $workflow = AutomationWorkflow::findOrFail($id);
        $workflow->delete();

        return response()->json([
            'success' => true,
            'message' => 'Workflow deleted successfully.',
        ]);
    }

    public function publish(int $id): JsonResponse
    {
        $workflow = AutomationWorkflow::with(['nodes', 'edges'])->findOrFail($id);

        // Validate graph structure before publishing
        $this->validator->validateGraph($workflow);

        $workflow->update([
            'status'  => WorkflowStatus::PUBLISHED->value,
            'version' => $workflow->version + 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Workflow published successfully (v{$workflow->version}).",
            'data'    => new WorkflowResource($workflow),
        ]);
    }

    public function archive(int $id): JsonResponse
    {
        $workflow = AutomationWorkflow::findOrFail($id);
        $workflow->update(['status' => WorkflowStatus::ARCHIVED->value]);

        return response()->json([
            'success' => true,
            'message' => 'Workflow archived successfully.',
            'data'    => new WorkflowResource($workflow),
        ]);
    }

    public function executeBatch(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'contact_ids' => ['nullable', 'array'],
            'contact_ids.*' => ['integer', 'exists:contacts,id'],
        ]);

        $workflow = AutomationWorkflow::findOrFail($id);

        if ($workflow->status->value !== 'published') {
            return response()->json([
                'success' => false,
                'message' => 'Workflow must be published before execution.',
            ], 422);
        }

        StartWorkflowForContactsBatchJob::dispatch($workflow->id, $request->input('contact_ids', []));

        return response()->json([
            'success' => true,
            'message' => 'Workflow execution queued for batch processing.',
        ]);
    }
}
