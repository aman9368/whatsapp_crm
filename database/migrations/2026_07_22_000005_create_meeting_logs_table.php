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
        Schema::create('meeting_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_id')->nullable()->constrained('meetings')->onDelete('set null')->comment('FK to meeting if available');
            $table->unsignedBigInteger('business_id')->nullable()->index()->comment('SaaS Tenant/Business owner ID');
            $table->string('provider', 32)->default('system')->comment('Provider enum: zoom, google_meet, teams, webex, system');
            $table->string('action', 191)->comment('Action performed e.g. create_meeting, oauth_refresh, webhook_processed');
            $table->json('request')->nullable()->comment('Sanitized API request payload (sensitive tokens scrubbed)');
            $table->json('response')->nullable()->comment('Sanitized API response payload');
            $table->integer('status_code')->nullable()->comment('HTTP status code returned by provider');
            $table->integer('duration_ms')->nullable()->comment('API execution duration in milliseconds');
            $table->text('error_message')->nullable()->comment('Exception message if failed');
            $table->timestamp('created_at')->useCurrent()->comment('Log timestamp');

            // Indexes for audit & telemetry performance
            $table->index(['business_id', 'action']);
            $table->index(['provider', 'status_code']);
            $table->index(['created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_logs');
    }
};
