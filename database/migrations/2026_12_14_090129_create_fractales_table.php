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
        Schema::create('fractales', function (Blueprint $table) {
            $table->id();

            // The creator of the fractal: if the user is deleted, their images are deleted as well
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('titre', 150);
            $table->text('description');
            $table->string('categorie',50);
            $table->text('ligne_commande');
            $table->integer('height');
            $table->integer('width');
            $table->string('auteur', 100);
            $table->date('date_creation');

            // Path to the image file within storage/app/public
            $table->string('chemin_thubnail', 100);
            $table->string('chemin_grand', 100);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fractales');
    }
};
