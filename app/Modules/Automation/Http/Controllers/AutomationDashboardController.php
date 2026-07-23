<?php

namespace App\Modules\Automation\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Automation\Enums\ExecutionStatus;
use App\Modules\Automation\Models\AutomationExecution;
use App\Modules\Automation\Models\AutomationLog;
use App\Modules\Automation\Models\AutomationWorkflow;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AutomationDashboardController extends Controller
{
    public function metrics(): JsonResponse
    {
        $totalWorkflows = AutomationWorkflow::count();
        $activeWorkflows = AutomationWorkflow::where('status', 'published')->count();

        $executionStats = AutomationExecution::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $running = $executionStats[ExecutionStatus::RUNNING->value] ?? 0;
        $waiting = $executionStats[ExecutionStatus::WAITING->value] ?? 0;
        $completed = $executionStats[ExecutionStatus::COMPLETED->value] ?? 0;
        $failed = $executionStats[ExecutionStatus::FAILED->value] ?? 0;
        $totalExecutions = array_sum($executionStats);

        $successRate = $totalExecutions > 0 ? round(($completed / $totalExecutions) * 100, 2) : 0.0;

        $avgTimeMs = AutomationLog::whereNotNull('execution_time_ms')->avg('execution_time_ms');

        return response()->json([
            'success' => true,
            'data' => [
                'total_workflows'  => $totalWorkflows,
                'active_workflows' => $activeWorkflows,
                'executions' => [
                    'total'        => $totalExecutions,
                    'running'      => $running,
                    'waiting'      => $waiting,
                    'completed'    => $completed,
                    'failed'       => $failed,
                    'success_rate' => $successRate,
                ],
                'avg_execution_time_ms' => round((float) $avgTimeMs, 2),
            ]
        ]);
    }
}
