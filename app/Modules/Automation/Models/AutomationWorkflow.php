<?php

namespace App\Modules\Automation\Models;

use App\Modules\Automation\Enums\WorkflowStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AutomationWorkflow extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'automation_workflows';

    protected $fillable = [
        'name',
        'description',
        'status',
        'version',
        'created_by',
    ];

    protected $casts = [
        'status' => WorkflowStatus::class,
        'version' => 'integer',
    ];

    public function nodes(): HasMany
    {
        return $this->hasMany(AutomationNode::class, 'workflow_id');
    }

    public function edges(): HasMany
    {
        return $this->hasMany(AutomationEdge::class, 'workflow_id');
    }

    public function executions(): HasMany
    {
        return $this->hasMany(AutomationExecution::class, 'workflow_id');
    }

    public function getStartNode(): ?AutomationNode
    {
        return $this->nodes()->where('type', 'start')->first();
    }
}
