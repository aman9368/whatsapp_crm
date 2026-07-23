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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('phone_number')->unique();
            $table->boolean('is_active')->default(true);
            /* 
             * is_opted_out means:
             * Has the user chosen to stop receiving messages?
             * Meaning:
             *              *
             * is_opted_out	Meaning	Can send WhatsApp messages?
             * false	User has not opted out	✅ Yes
             * true	User has opted out	❌ No
             */
            $table->boolean('is_opted_out')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
