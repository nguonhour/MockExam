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
        Schema::create('student_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('ranking_type');
            $table->enum('exam_level', ['easy', 'medium', 'hard'])->nullable();
            $table->unsignedInteger('rank_position');
            $table->decimal('average_score', 5, 2);
            $table->decimal('hightest_score', 5, 2);
            $table->decimal('latest_score', 5, 2);
            $table->unsignedInteger('total_exams_taken');
            $table->unsignedInteger('exams_passed');
            $table->decimal('pass_rate', 5, 2);
            $table->decimal('total_points_earned', 10, 2);
            $table->unsignedInteger('total_time_spent_minutes');
            $table->timestamp('ranking_date');
            $table->string('ranking_period');
            $table->timestamps();

            $table->unique(['user_id', 'category_id', 'ranking_type', 'ranking_period', 'exam_level'], 'student_rankings_unique_idx');
            $table->index(['category_id', 'ranking_type', 'rank_position']);
            $table->index(['ranking_type', 'ranking_period']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_rankings');
    }
};
