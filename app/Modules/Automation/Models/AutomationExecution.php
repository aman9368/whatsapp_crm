<?php

namespace App\Modules\Automation\Models;

use App\Modules\Automation\Enums\ExecutionStatus;
use App\Modules\Contacts\Models\Contact;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AutomationExecution extends Model
{
    use HasFactory;

    protected $table = 'automation_executions';

    protected $fillable = [
        'workflow_id',
        'contact_id',
        'current_node_id',
        'status',
        'context_data',
        'started_at',
        'completed_at',
        'failed_at',
    ];

    protected $casts = [
        'status' => ExecutionStatus::class,
        'context_data' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'failed_at' => 'datetime',
    ];

    public function workflow(): BelongsTo
    {
        return $this->belongsTo(AutomationWorkflow::class, 'workflow_id');
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }

    public function currentNode(): BelongsTo
    {
        return $this->belongsTo(AutomationNode::class, 'current_node_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(AutomationLog::class, 'execution_id');
    }
}
