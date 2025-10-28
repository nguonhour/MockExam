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
        Schema::create('image_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_profile_id')->constrained()->onDelete('cascade'); // Link to user_profiles table
            $table->string('image_name')->nullable(); // Original filename
            $table->string('image_path')->nullable(); // File path to stored image
            $table->string('image_type')->nullable(); // Type of image (e.g., 'profile', 'cover')
            $table->unsignedBigInteger('image_size')->nullable(); // Size of image file in kilobytes
            $table->string('mime_type')->nullable(); // MIME type of the image
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->index(['user_profile_id', 'image_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('image_profiles');
    }
};
