<?php

namespace Tests\Feature\Automation;

use App\Modules\Automation\Contracts\WorkflowEngineInterface;
use App\Modules\Automation\Models\AutomationWorkflow;
use App\Modules\Contacts\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkflowEngineTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_start_and_execute_simple_workflow(): void
    {
        $contact = Contact::create([
            'phone_number' => '1234567890',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'is_active' => true,
        ]);

        $workflow = AutomationWorkflow::create([
            'name' => 'Onboarding Workflow',
            'status' => 'published',
        ]);

        $startNode = $workflow->nodes()->create([
            'type' => 'start',
            'label' => 'Start',
        ]);

        $templateNode = $workflow->nodes()->create([
            'type' => 'send_template',
            'label' => 'Send Welcome Template',
            'config' => ['template_id' => 10],
        ]);

        $endNode = $workflow->nodes()->create([
            'type' => 'end',
            'label' => 'End',
        ]);

        $workflow->edges()->create([
            'source_node_id' => $startNode->id,
            'target_node_id' => $templateNode->id,
            'condition_type' => 'always',
        ]);

        $workflow->edges()->create([
            'source_node_id' => $templateNode->id,
            'target_node_id' => $endNode->id,
            'condition_type' => 'always',
        ]);

        $engine = app(WorkflowEngineInterface::class);
        $execution = $engine->startWorkflow($workflow, $contact->id);

        $this->assertDatabaseHas('automation_executions', [
            'id' => $execution->id,
            'workflow_id' => $workflow->id,
            'contact_id' => $contact->id,
        ]);

        $this->assertDatabaseHas('automation_logs', [
            'execution_id' => $execution->id,
            'event' => 'workflow_started',
        ]);
    }
}
