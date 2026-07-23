<?php

use App\Modules\Automation\Http\Controllers\AutomationDashboardController;
use App\Modules\Automation\Http\Controllers\WebhookController;
use App\Modules\Automation\Http\Controllers\WorkflowController;
use App\Modules\Automation\Http\Controllers\WorkflowEdgeController;
use App\Modules\Automation\Http\Controllers\WorkflowNodeController;
use Illuminate\Support\Facades\Route;

// Public Webhook Entrypoints (No auth needed, verified via signature/payload)
Route::post('api/v1/automations/webhooks/{provider}', [WebhookController::class, 'handle']);

// Protected Management APIs
Route::prefix('api/v1/automations')
    ->middleware(['api', 'auth:sanctum'])
    ->group(function () {

        // Dashboard Metrics
        Route::get('dashboard/metrics', [AutomationDashboardController::class, 'metrics']);

        // Workflow CRUD & Actions
        Route::get('workflows', [WorkflowController::class, 'index']);
        Route::post('workflows', [WorkflowController::class, 'store']);
        Route::get('workflows/{id}', [WorkflowController::class, 'show']);
        Route::put('workflows/{id}', [WorkflowController::class, 'update']);
        Route::delete('workflows/{id}', [WorkflowController::class, 'destroy']);
        Route::post('workflows/{id}/publish', [WorkflowController::class, 'publish']);
        Route::post('workflows/{id}/archive', [WorkflowController::class, 'archive']);
        Route::post('workflows/{id}/execute', [WorkflowController::class, 'executeBatch']);

        // Node System APIs (Workflow Builder)
        Route::post('workflows/{workflowId}/nodes', [WorkflowNodeController::class, 'store']);
        Route::put('workflows/{workflowId}/nodes/{nodeId}', [WorkflowNodeController::class, 'update']);
        Route::delete('workflows/{workflowId}/nodes/{nodeId}', [WorkflowNodeController::class, 'destroy']);

        // Edge System APIs (Workflow Graph Connections)
        Route::post('workflows/{workflowId}/edges', [WorkflowEdgeController::class, 'store']);
        Route::delete('workflows/{workflowId}/edges/{edgeId}', [WorkflowEdgeController::class, 'destroy']);
    });
