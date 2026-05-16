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
         // Serves as the room layout config — ticket_seats references it lazily.
        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')
                  ->constrained('screening_rooms')->cascadeOnDelete();
            $table->unsignedTinyInteger('seat_tier_id');
            $table->foreign('seat_tier_id')->references('id')->on('seat_tiers');
            $table->unsignedTinyInteger('seat_type_id');
            $table->foreign('seat_type_id')->references('id')->on('seat_types');
            $table->char('row_label', 1);               // A, B, C …
            $table->unsignedSmallInteger('col_number');  // 1, 2, 3 …
            // Physical condition — independent of any showtime
            $table->enum('status', ['available', 'broken', 'aisle'])->default('available');
            $table->unique(['room_id', 'row_label', 'col_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
