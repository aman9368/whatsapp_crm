<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Purpose: Pivot table that records which broadcast lists an admin selected
     * when creating or editing a campaign. This is the "intent" layer —
     * it persists even after campaign_contacts (the execution snapshot) is built.
     *
     * Why it's separate from campaign_contacts:
     * - campaign_broadcast_lists = "which lists were chosen" (permanent, editable)
     * - campaign_contacts        = "which unique contacts were targeted" (generated at run-time)
     *
     * Indexes:
     * - Unique composite (campaign_id, broadcast_list_id): prevents duplicate list assignments.
     * - FK indexes on both columns for fast JOIN lookups during audience building.
     */
    public function up(): void
    {
        Schema::create('campaign_broadcast_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')
                ->constrained('campaigns')
                ->cascadeOnDelete();
            $table->foreignId('broadcast_list_id')
                ->constrained('broadcast_lists')
                ->cascadeOnDelete();
            $table->timestamps();

            // Guarantee each list is only attached once per campaign
            $table->unique(
                ['campaign_id', 'broadcast_list_id'],
                'uq_campaign_broadcast_list'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_broadcast_lists');
    }
};
