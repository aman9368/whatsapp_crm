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
        Schema::create('meeting_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_id')->constrained('meetings')->onDelete('cascade')->comment('FK to meeting');
            $table->string('name', 191)->comment('Participant full name');
            $table->string('email', 191)->nullable()->comment('Participant email address');
            $table->string('role', 32)->default('attendee')->comment('Role: host, cohost, attendee');
            $table->timestamp('join_time')->nullable()->comment('Actual join timestamp');
            $table->timestamp('leave_time')->nullable()->comment('Actual leave timestamp');
            $table->integer('duration')->nullable()->comment('Total attendance duration in seconds');
            $table->string('attendance_status', 32)->default('invited')->comment('Status: invited, attended, absent');
            $table->timestamps();

            // Compound Indexes for fast attendance reporting and lookup
            $table->index(['meeting_id', 'email']);
            $table->index(['meeting_id', 'attendance_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meeting_participants');
    }
};
