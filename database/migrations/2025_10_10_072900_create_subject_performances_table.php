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
        Schema::create('subject_performances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->string('subject_name');

            // Overall Statistics
            $table->decimal('overall_average_score', 5, 2)->default(0);
            $table->decimal('highest_score_achieved', 5, 2)->default(0);
            $table->decimal('latest_score', 5, 2)->default(0);
            $table->decimal('first_score', 5, 2)->nullable();

            // Level-wise Statistics
            $table->decimal('easy_average_score', 5, 2)->nullable();
            $table->decimal('medium_average_score', 5, 2)->nullable();
            $table->decimal('hard_average_score', 5, 2)->nullable();

            // Question Type Performance
            $table->decimal('multiple_choice_avg', 5, 2)->nullable();
            $table->decimal('true_false_avg', 5, 2)->nullable();
            $table->decimal('short_answer_avg', 5, 2)->nullable();
            $table->decimal('essay_avg', 5, 2)->nullable();

            // Exam Counts
            $table->unsignedInteger('total_exams_taken')->default(0);
            $table->unsignedInteger('easy_exams_taken')->default(0);
            $table->unsignedInteger('medium_exams_taken')->default(0);
            $table->unsignedInteger('hard_exams_taken')->default(0);

            // Pass/Fail Statistics
            $table->unsignedInteger('exams_passed')->default(0);
            $table->decimal('pass_rate', 5, 2)->default(0);
            $table->decimal('passing_threshold', 5, 2)->default(60.00);

            // Time Statistics
            $table->unsignedInteger('total_time_spent_minutes')->default(0);
            $table->decimal('average_exam_duration_minutes', 8, 2)->default(0);
            $table->unsignedInteger('fastest_completion_time')->nullable();
            $table->unsignedInteger('slowest_completion_time')->nullable();

            // Improvement Tracking
            $table->decimal('improvement_rate', 5, 2)->default(0);
            $table->enum('performance_trend', ['improving', 'declining', 'stable', 'fluctuating'])->default('stable');
            $table->integer('consecutive_improvements')->default(0);
            $table->integer('consecutive_declines')->default(0);

            // Streak Tracking
            $table->integer('current_study_streak')->default(0); // Days
            $table->integer('longest_study_streak')->default(0);
            $table->date('last_study_date')->nullable();

            // Engagement Metrics
            $table->decimal('completion_rate', 5, 2)->default(0); // Percentage of started exams completed
            $table->integer('questions_answered')->default(0);
            $table->integer('correct_answers')->default(0);
            $table->decimal('accuracy_rate', 5, 2)->default(0);

            // Timestamps
            $table->timestamp('last_exam_date')->nullable();
            $table->timestamp('best_score_date')->nullable();
            $table->timestamp('first_exam_date')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'subject_id']);
            $table->index(['user_id', 'performance_trend']);
            $table->index(['subject_id', 'overall_average_score']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subject_performances');
    }
};
