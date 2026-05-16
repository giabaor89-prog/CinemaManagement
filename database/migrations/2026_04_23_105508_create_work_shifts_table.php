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
        // Actual attendance records (the "what really happened" side)
        // Paired with work_schedules to enable planned-vs-actual tracking
        Schema::create('work_shifts', function (Blueprint $table) {
            $table->id();
            // Null = unplanned / emergency shift with no prior schedule
            $table->foreignId('schedule_id')
                  ->nullable()->constrained('work_schedules')->nullOnDelete();
            $table->foreignId('staff_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('cinema_branches')->cascadeOnDelete();
            $table->date('work_date');
            $table->dateTime('clock_in');
            $table->dateTime('clock_out')->nullable();
            // base_salary   : fixed contract amount for this shift
            // actual_salary : after OT, bonuses, or penalties
            $table->unsignedInteger('base_salary')->default(0);
            $table->unsignedInteger('actual_salary')->default(0);
            $table->enum('status', ['active', 'completed', 'absent'])->default('active');
            $table->text('note')->nullable();
            $table->foreignId('confirmed_by')
                  ->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_shifts');
    }
};
