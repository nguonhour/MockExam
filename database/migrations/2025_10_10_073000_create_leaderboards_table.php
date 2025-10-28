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
        Schema::create('leaderboards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('cascade');
            $table->string('leaderboard_type');
            $table->enum('exam_level', ['easy', 'medium', 'hard'])->nullable();
            $table->string('time_period');
            $table->json('top_students');
            $table->timestamp('last_updated');
            $table->timestamps();

            $table->unique(['category_id', 'leaderboard_type', 'time_period', 'exam_level'], 'leaderboards_unique_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaderboards');
    }
};
