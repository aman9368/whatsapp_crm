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
        Schema::create('meeting_accounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id')->index()->comment('SaaS Tenant/Business owner ID');
            $table->string('provider', 32)->comment('Provider enum: zoom, google_meet, teams, webex');
            $table->string('provider_account_id', 191)->comment('Account/User ID returned by provider');
            $table->string('email', 191)->comment('Email address associated with connected provider account');
            $table->string('display_name', 191)->nullable()->comment('Account display name / label');
            $table->text('access_token')->comment('Encrypted OAuth access token');
            $table->text('refresh_token')->nullable()->comment('Encrypted OAuth refresh token');
            $table->timestamp('token_expires_at')->nullable()->comment('Expiration timestamp for access token');
            $table->string('status', 32)->default('active')->comment('Status: active, expired, disconnected');
            $table->timestamp('last_synced_at')->nullable()->comment('Timestamp of last successful meeting sync');
            $table->unsignedBigInteger('created_by')->nullable()->comment('User ID who connected this account');
            $table->timestamps();

            // Foreign Key
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');

            // Unique Constraint: A business can connect a provider account only once
            $table->unique(['business_id', 'provider', 'provider_account_id'], 'uniq_meeting_account_provider');

            // Compound Indexes for fast querying
            $table->index(['provider', 'status']);
            $table->index(['status', 'token_expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_accounts');
    }
};
