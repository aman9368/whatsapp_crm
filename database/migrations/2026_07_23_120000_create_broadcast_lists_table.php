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
        Schema::create('broadcast_lists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('created_by')->default(1)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('broadcast_list_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('broadcast_list_id')->constrained('broadcast_lists')->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['broadcast_list_id', 'contact_id'], 'idx_bcast_list_contact_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('broadcast_list_contacts');
        Schema::dropIfExists('broadcast_lists');
    }
};
