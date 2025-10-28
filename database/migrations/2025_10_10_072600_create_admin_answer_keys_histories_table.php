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
        Schema::create('admin_answer_keys_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');
            $table->foreignId('answer_key_id')->constrained('admin_answer_keys')->onDelete('cascade');
            $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
            $table->string('action');
            $table->json('old_answer_key')->nullable();
            $table->json('new_answer_key')->nullable();
            $table->json('affected_questions')->nullable();
            $table->text('change_reason')->nullable();
            $table->boolean('requires_regrading')->default(false);
            $table->unsignedInteger('affected_attempts_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_answer_keys_histories');
    }
};
