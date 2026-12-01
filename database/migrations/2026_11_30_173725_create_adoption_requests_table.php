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
        Schema::create('adoption_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('adoption_dog_id')->constrained('adoption_dogs')->cascadeOnDelete();
            $table->string('status')->default('pending')->index();
            $table->text('message')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'adoption_dog_id'], 'adoption_requests_user_dog_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adoption_requests');
    }
};
