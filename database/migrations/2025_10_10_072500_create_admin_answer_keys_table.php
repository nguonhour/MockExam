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
        Schema::create('admin_answer_keys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('last_updated_by')->constrained('users')->onDelete('cascade');
            $table->json('answer_key');
            $table->json('question_details');
            $table->decimal('total_points', 8, 2);
            $table->decimal('passing_score', 5, 2);
            $table->boolean('is_current')->default(true);
            $table->unsignedInteger('version')->default(1);
            $table->text('version_notes')->nullable();
            $table->timestamp('effective_from')->nullable();
            $table->timestamp('effective_until')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_answer_keys');
    }
};
