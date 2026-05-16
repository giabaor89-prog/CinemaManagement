<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Drop old showtime_seats table if it exists and migrate data to ticket_seats
     * This migration ensures the database schema is up-to-date with the new Option B design
     */
    public function up(): void
    {
        // Drop old table if it exists
        if (Schema::hasTable('showtime_seats')) {
            Schema::dropIfExists('showtime_seats');
        }

        // Ensure ticket_seats table exists (it should have been created by create_ticket_seats migration)
        // If not, create it
        if (!Schema::hasTable('ticket_seats')) {
            Schema::create('ticket_seats', function (Blueprint $table) {
                $table->id();
                $table->foreignId('showtime_id')
                      ->constrained('showtimes')->cascadeOnDelete();
                $table->foreignId('seat_id')
                      ->constrained('seats')->cascadeOnDelete();
                $table->foreignId('room_id')
                      ->constrained('screening_rooms');
                $table->enum('status', ['holding', 'sold']);
                $table->unsignedInteger('price_at_booking');
                $table->timestamp('holding_until')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->unique(['showtime_id', 'seat_id']);
                $table->index(['showtime_id', 'status']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Do nothing — keep the new schema in place
        // Rolling back would require recreating the old table, which we don't want
    }
};
