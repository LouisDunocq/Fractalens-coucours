<?php

namespace Database\Seeders;

use App\Models\Fractale;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FractaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $alice = User::where('email', 'alice@example.com')->firstOrFail();
        $bob = User::where('email', 'bob@example.com')->firstOrFail();
        $charlie = User::where('email', 'charlie@example.com')->firstOrFail();


        $alice->fractales()->create([
            'titre' => 'Nébuleuse',
            'description' => 'Une fractale de type Julia.',
            'categorie' => 'Julia',
            'ligne_commande' => 'julia',
            'height' => 800,
            'width' => 800,
            'auteur' => $alice->name,
            'date_creation' => now()->toDateString(),
            'chemin_thubnail' => 'fractales/julia1.png',
            'chemin_grand' => 'fractales/julia1.png',
        ]);

        $bob->fractales()->create([
            'titre' => 'Abysse',
            'description' => 'Une fractale de type Mandelbrot.',
            'categorie' => 'Mandelbrot',
            'ligne_commande' => 'mandelbrot',
            'height' => 800,
            'width' => 800,
            'auteur' => $bob->name,
            'date_creation' => now()->toDateString(),
            'chemin_thubnail' => 'fractales/mandelbrot1.png',
            'chemin_grand' => 'fractales/mandelbrot1.png',
        ]);

        $charlie->fractales()->create([
            'titre' => 'Aurore',
            'description' => 'Une fractale libre.',
            'categorie' => 'Libre',
            'ligne_commande' => 'libre',
            'height' => 800,
            'width' => 800,
            'auteur' => $charlie->name,
            'date_creation' => now()->toDateString(),
            'chemin_thubnail' => 'fractales/libre1.png',
            'chemin_grand' => 'fractales/libre1.png',
        ]);
    }
}
