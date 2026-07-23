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
        Schema::create('meeting_webhooks', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 32)->comment('Provider enum: zoom, google_meet, teams, webex');
            $table->string('event_name', 191)->comment('Event string e.g. meeting.created, meeting.ended');
            $table->string('provider_event_id', 191)->nullable()->index()->comment('Unique event UUID for replay attack protection');
            $table->json('payload_json')->comment('Raw JSON webhook payload');
            $table->timestamp('processed_at')->nullable()->comment('Processing completion timestamp');
            $table->integer('retry_count')->default(0)->comment('Processing retry attempts');
            $table->timestamps();

            // Indexes for queue processing and deduplication
            $table->index(['provider', 'event_name']);
            $table->index(['processed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_webhooks');
    }
};
