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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->onDelete('cascade');
            $table->foreignId('university_id')->nullable()->constrained('universities')->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('cascade');
            $table->string('country')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('SET NULL');
            $table->string('title');
            $table->text('description');
            $table->enum('question_type', [
                'multiple_choice', 
                'true_false', 
                'short_answer', 
                'essay', 
                'fill_in_blank',
                'matching',
                'ordering'
            ])->default('multiple_choice');
            // $table->enum('question_type', ['multiple_choice', 'true_false', 'short_answer']);
            $table->string('image_url')->nullable();
            $table->json('choices')->nullable();
            $table->json('choice_images')->nullable();
            $table->string('correct_answer')->nullable();
            $table->text('explanation')->nullable();
            $table->enum('difficulty_level', ['easy', 'medium', 'hard'])->default('medium');
            $table->json('tags')->nullable();
            $table->text('reference_materials')->nullable();
            $table->json('learning_objectives')->nullable();

            $table->decimal('points', 8,2)->default(1.00);
            $table->unsignedInteger('time_limit')->nullable();
            $table->unsignedSmallInteger('order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['exam_id', 'is_active']);
            $table->index(['subject_id', 'university_id']);
            $table->index(['category_id', 'difficulty_level']);
            $table->index(['created_by', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
