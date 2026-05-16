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
         Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('original_title')->nullable();
            $table->string('slug')->unique();
            $table->date('release_date')->nullable();
            $table->enum('status', ['coming_soon', 'now_showing', 'ended'])
                  ->default('coming_soon');
            $table->unsignedSmallInteger('duration')->nullable(); // minutes
            $table->string('rating_age', 10)->nullable();         // P, T13, T16, T18
            $table->decimal('score', 3, 1)->nullable();           // 0.0 – 10.0
            $table->unsignedInteger('vote_count')->default(0);
            $table->text('description')->nullable();
            $table->string('language', 50)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('director')->nullable();
            $table->string('poster_url')->nullable();
            $table->string('trailer_url')->nullable();
            $table->string('backdrop_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('moviess');
    }
};
