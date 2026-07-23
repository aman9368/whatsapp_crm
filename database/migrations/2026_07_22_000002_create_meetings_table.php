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
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id')->index()->comment('SaaS Tenant/Business owner ID');
            $table->foreignId('meeting_account_id')->constrained('meeting_accounts')->onDelete('cascade')->comment('FK to connected account');
            $table->string('provider', 32)->comment('Provider enum: zoom, google_meet, teams, webex');
            $table->string('provider_meeting_id', 191)->index()->comment('Unique meeting ID assigned by provider');
            $table->string('provider_uuid', 191)->nullable()->comment('Instance UUID assigned by provider');
            $table->string('topic', 255)->comment('Title/Topic of the meeting');
            $table->text('agenda')->nullable()->comment('Detailed agenda / text summary');
            $table->text('description')->nullable()->comment('Extended meeting description');
            $table->string('password', 64)->nullable()->comment('Encrypted or plain passcode');
            $table->string('timezone', 64)->default('UTC')->comment('Timezone string (e.g. Asia/Kolkata)');
            $table->timestamp('start_time')->index()->comment('Scheduled start time of the meeting');
            $table->integer('duration')->default(30)->comment('Meeting duration in minutes');
            $table->string('type', 32)->default('scheduled')->comment('Type: scheduled, instant, recurring');
            $table->text('join_url')->comment('Public join URL for participants');
            $table->text('host_url')->nullable()->comment('Privileged host start URL');
            $table->boolean('waiting_room')->default(true)->comment('Enable waiting room setting');
            $table->boolean('host_video')->default(true)->comment('Enable host video setting');
            $table->boolean('participant_video')->default(true)->comment('Enable participant video setting');
            $table->boolean('join_before_host')->default(false)->comment('Allow participants to join before host');
            $table->boolean('recording_enabled')->default(false)->comment('Automatic cloud recording setting');
            $table->string('status', 32)->default('scheduled')->comment('Status: scheduled, started, ended, cancelled');
            $table->unsignedBigInteger('created_by')->nullable()->comment('User ID who created meeting');
            $table->unsignedBigInteger('updated_by')->nullable()->comment('User ID who last updated meeting');
            $table->timestamp('last_synced_at')->nullable()->comment('Timestamp of last sync from provider API');
            $table->timestamps();
            $table->softDeletes();

            // Foreign Keys
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');

            // Unique constraint: A provider meeting ID must be unique per business + provider
            $table->unique(['business_id', 'provider', 'provider_meeting_id'], 'uniq_meeting_provider_id');

            // Compound Indexes for optimal dashboard and API performance
            $table->index(['business_id', 'status', 'start_time']);
            $table->index(['provider', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
