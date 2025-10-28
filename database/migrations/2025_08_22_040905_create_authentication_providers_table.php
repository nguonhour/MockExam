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
        Schema::create('authentication_providers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('provider_name', ['email', 'phone', 'google', 'facebook', 'firebase']);
            $table->string('provider_id');
            $table->string('identifier');
            $table->json('provider_data')->nullable(); // Additional data from the provider
            $table->boolean('is_primary')->default(false); // Indicates if this is the primary
            $table->timestamp('verified_at')->nullable(); // Last time this provider was used
            $table->timestamps();

            $table->unique(['provider_name', 'identifier']);
            $table->index(['user_id', 'provider_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('authentication_providers');
    }
};
