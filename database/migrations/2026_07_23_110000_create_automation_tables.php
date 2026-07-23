<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Workflows Table
        Schema::create('automation_workflows', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status')->default('draft'); // draft, published, archived
            $table->unsignedInteger('version')->default(1);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'created_at']);
        });

        // 2. Workflow Nodes Table
        Schema::create('automation_nodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_id')->constrained('automation_workflows')->onDelete('cascade');
            $table->string('type'); // start, send_template, send_message, wait, condition, delay, send_zoom, payment, email, end
            $table->string('label')->nullable();
            $table->json('config')->nullable(); // Resource bindings: template_id, meeting_id, product_id, delay_seconds, etc.
            $table->integer('pos_x')->default(0);
            $table->integer('pos_y')->default(0);
            $table->timestamps();

            $table->index(['workflow_id', 'type']);
        });

        // 3. Workflow Edges Table (Graph connections between nodes)
        Schema::create('automation_edges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_id')->constrained('automation_workflows')->onDelete('cascade');
            $table->foreignId('source_node_id')->constrained('automation_nodes')->onDelete('cascade');
            $table->foreignId('target_node_id')->constrained('automation_nodes')->onDelete('cascade');
            $table->string('condition_type')->default('always'); // always, accept, reject, payment_success, payment_failed, custom
            $table->json('condition_value')->nullable();
            $table->timestamps();

            $table->index(['workflow_id', 'source_node_id']);
            $table->index(['workflow_id', 'target_node_id']);
        });

        // 4. Executions Table (Contact workflow runtime instance)
        Schema::create('automation_executions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_id')->constrained('automation_workflows')->onDelete('cascade');
            $table->foreignId('contact_id')->constrained('contacts')->onDelete('cascade');
            $table->foreignId('current_node_id')->nullable()->constrained('automation_nodes')->onDelete('set null');
            $table->string('status')->default('pending'); // pending, running, waiting, completed, failed, cancelled
            $table->json('context_data')->nullable(); // Execution state variables
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->timestamps();

            $table->index(['workflow_id', 'status']);
            $table->index(['contact_id', 'status']);
            $table->index(['current_node_id', 'status']);
        });

        // 5. Execution Logs Table (Telemetry and step execution history)
        Schema::create('automation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('execution_id')->constrained('automation_executions')->onDelete('cascade');
            $table->foreignId('workflow_id')->constrained('automation_workflows')->onDelete('cascade');
            $table->foreignId('contact_id')->constrained('contacts')->onDelete('cascade');
            $table->foreignId('node_id')->nullable()->constrained('automation_nodes')->onDelete('set null');
            $table->foreignId('previous_node_id')->nullable()->constrained('automation_nodes')->onDelete('set null');
            $table->string('event'); // node_entered, node_executed, condition_evaluated, webhook_received, error
            $table->string('status'); // success, failed, waiting
            $table->json('payload')->nullable();
            $table->text('error_message')->nullable();
            $table->unsignedInteger('execution_time_ms')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['execution_id', 'created_at']);
            $table->index(['workflow_id', 'contact_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('automation_logs');
        Schema::dropIfExists('automation_executions');
        Schema::dropIfExists('automation_edges');
        Schema::dropIfExists('automation_nodes');
        Schema::dropIfExists('automation_workflows');
    }
};
