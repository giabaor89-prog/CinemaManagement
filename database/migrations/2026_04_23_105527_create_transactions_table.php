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
        // Status transition rules (see RoleManager.txt):
        //   pending  → success  : staff, manager, owner
        //   success  → refunded : manager, owner only
        // Enforced in TransactionService — status may only change once
        // FK: invoices (G6), users (G3)
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
 
            $table->foreignId('invoice_id')
                  ->constrained('invoices')->cascadeOnDelete();
 
            $table->string('payment_method', 50); // cash, transfer, card, momo …
            $table->string('gateway_txn_id')->nullable();
 
            $table->enum('status', ['pending', 'success', 'failed', 'refunded'])
                  ->default('pending');
 
            // Who last changed the status (null = set by system at creation)
            $table->foreignId('updated_by')
                  ->nullable()->constrained('users')->nullOnDelete();
 
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
