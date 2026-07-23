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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id')->default(1)->index();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('template_id')->index();
            $table->string('status', 30)->default('draft')->index();
            
            // Counter caching fields for high performance without expensive count queries
            $table->unsignedInteger('total_contacts')->default(0);
            $table->unsignedInteger('processed_contacts')->default(0);
            $table->unsignedInteger('successful_contacts')->default(0);
            $table->unsignedInteger('failed_contacts')->default(0);

            $table->timestamp('scheduled_at')->nullable()->index();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedBigInteger('created_by')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['business_id', 'status'], 'idx_campaigns_biz_status');
            $table->index(['status', 'scheduled_at'], 'idx_campaigns_status_sched');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
