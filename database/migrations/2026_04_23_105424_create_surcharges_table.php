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
        // Price add-on for special dates / events
        // Normal days have NO row here — rate is implicitly 0
        Schema::create('surcharges', function (Blueprint $table) {
            $table->id();
            $table->string('event_name', 100); // "Lunar New Year", "Christmas"
            // Single date OR date range — one must be set
            $table->date('date')->nullable();
            $table->date('date_from')->nullable();
            $table->date('date_to')->nullable();
            // null = applies to all seat tiers
            $table->unsignedTinyInteger('seat_tier_id')->nullable();
            $table->foreign('seat_tier_id')
                  ->references('id')->on('seat_tiers')->nullOnDelete();
            // null = system-wide; only owner can set null branch
            $table->foreignId('branch_id')
                  ->nullable()->constrained('cinema_branches')->nullOnDelete();
            // Additional rate: 0.00=+0%  0.50=+50%  1.00=+100%
            $table->decimal('rate', 4, 2)->default(0.00);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surcharges');
    }
};
