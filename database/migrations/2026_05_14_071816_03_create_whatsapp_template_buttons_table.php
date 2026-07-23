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
        Schema::create('whatsapp_template_buttons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')
                  ->constrained('whatsapp_templates')
                  ->cascadeOnDelete();
            $table->string('button_type')->index();
            $table->string('text');
            $table->text('url')->nullable();
            $table->string('phone')->nullable();
            $table->text('payload')->nullable();
            $table->integer('sort_order')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_template_buttons');
    }
};
