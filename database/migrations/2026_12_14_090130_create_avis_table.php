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
        Schema::create('avis', function (Blueprint $table) {
            $table->id();

            // Who rated it, and which fractal
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fractale_id')->constrained('fractales')->cascadeOnDelete();

            // Score from 1 to 5 (to be adjusted if the competition requires a different scale)
            $table->decimal('valeur', 3, 2);
            $table->text('avis');
            $table->timestamps();

            // A user can rate the same fractal only once.
            $table->unique(['user_id', 'fractale_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avis');
    }
};
