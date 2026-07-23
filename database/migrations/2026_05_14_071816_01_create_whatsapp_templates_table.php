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
        Schema::create('whatsapp_templates', function (Blueprint $table) {
            $table->id();
            $table->string('meta_template_id')->unique();
            $table->string('meta_business_id')->index();
            $table->string('name')->index();
            $table->string('language');
            $table->string('category');
            $table->string('sub_category')->nullable();
            $table->string('parameter_format');
            $table->string('status');
            $table->boolean('disable_ios_autofill')->default(false);
            $table->boolean('is_primary_device_delivery_only')->default(false);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_templates');
    }
};
