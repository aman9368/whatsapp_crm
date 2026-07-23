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
        Schema::create('whatsapp_template_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')
                  ->constrained('whatsapp_templates')
                  ->cascadeOnDelete();
            $table->string('type')->index();
            $table->string('format')->nullable();
            $table->longText('text')->nullable();
            $table->json('example_json')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_template_components');
    }
};
