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
        Schema::create('student_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('exam_attempt_id')->constrained('exam_attempts')->onDelete('cascade');

            // Snapshot data (stored at time of exam)
            $table->string('exam_title');
            $table->string('category_name');
            $table->enum('exam_level', ['basic', 'mid', 'advanced']);

            // Scoring
            $table->decimal('score_percentage', 5, 2);
            $table->decimal('points_earned', 8, 2);
            $table->decimal('points_possible', 8, 2);
            $table->unsignedInteger('correct_answers');
            $table->unsignedInteger('total_questions');

            // Timing
            $table->unsignedInteger('time_taken_seconds');
            $table->timestamp('completed_at');

            // Status
            $table->boolean('is_passed');
            $table->string('grade')->nullable();

            // Additional metadata
            $table->text('feedback')->nullable();
            $table->timestamp('started_at');
            // $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'category_id']);
            $table->index(['category_id', 'score_percentage']);
            $table->index(['exam_level', 'score_percentage']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_results');
    }
};
