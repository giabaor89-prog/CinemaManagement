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
        Schema::create('seat_tiers', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('name', 50)->unique(); // Standard, VIP, Premium, Sweetbox
            $table->decimal('price_multiplier', 4, 2)->default(1.00);
            // Final price = base_price × price_multiplier × (1 + surcharge.rate)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seat_tiers');
    }
};
