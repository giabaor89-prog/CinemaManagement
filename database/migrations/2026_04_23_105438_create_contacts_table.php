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
        // Routing: branch_id NULL → owner | branch_id set → manager of that branch
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('category_id');
            $table->foreign('category_id')
                  ->references('id')->on('contact_categories');
            $table->foreignId('branch_id')
                  ->nullable()->constrained('cinema_branches')->nullOnDelete();
            $table->string('sender_name');
            $table->string('sender_email');
            $table->text('message');
            $table->enum('status', ['unread', 'read', 'resolved'])->default('unread');
            $table->foreignId('handled_by')
                  ->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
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
