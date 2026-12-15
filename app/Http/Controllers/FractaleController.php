<?php

namespace App\Http\Controllers;

use App\Models\Fractale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class FractaleController extends Controller
{
    public function accueil()
    {
        // On prend 3 fractales au hasard dans la base,
        // avec leur auteur et la moyenne de leurs notes
        $fractales = Fractale::with('utilisateur')
            ->withAvg('avis', 'valeur')
            ->inRandomOrder()
            ->limit(3)
            ->get();

        // On envoie la liste à la vue "welcome" sous le nom $fractales
        return view('welcome', ['fractales' => $fractales]);
    }

    public function creer()
    {
        return view('fractales.creer');
    }


    public function enregistrer(Request $request)
    {
        $donnees = $request->validate([
            'titre' => 'required|string|max:150',
            'description' => 'required|string',
            'categorie' => 'required|in:Julia,Mandelbrot,Libre',
            'ligne_commande' => 'required|string',
            'height' => 'required|integer|min:1',
            'width' => 'required|integer|min:1',
            'thumbnail' => 'required|image|max:5120',
            'image_grande' => 'required|image|max:10240',
        ]);

        $cheminThumbnail = $request->file('thumbnail')
            ->store('images/thumbnail', 'public');

        $cheminGrand = $request->file('image_grande')
            ->store('images/large', 'public');

        auth()->user()->fractales()->create([
            'titre' => $donnees['titre'],
            'description' => $donnees['description'],
            'categorie' => $donnees['categorie'],
            'ligne_commande' => $donnees['ligne_commande'],
            'height' => $donnees['height'],
            'width' => $donnees['width'],
            'auteur' => auth()->user()->name,
            'date_creation' => now()->toDateString(),
            'chemin_thubnail' => $cheminThumbnail,
            'chemin_grand' => $cheminGrand,
        ]);

        return redirect()->route('users.edit', auth()->user())
            ->with('status', 'Votre fractale a bien été déposée !');
    }

    public function show(Fractale $fractale)
    {
        $fractale->loadAvg('avis', 'valeur');

        return view('fractales.show', ['fractale' => $fractale]);
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function classement(Request $request)
    {
        $request->validate([
            'categorie' => 'nullable|in:Julia,Mandelbrot,Libre',
        ]);

        $categorie = $request->query('categorie');

        $fractals = Fractale::with('utilisateur')
            ->withAvg('avis', 'valeur')
            ->withCount('avis')
            ->filtrerParCategorie($categorie)
            ->orderByDesc('avis_avg_valeur')
            ->get();

        return view('classement.index', [
            'fractals' => $fractals,
            'categorie' => $categorie,
        ]);
    }

    public function index(Request $request)
    {
        $request->validate([
            'categorie' => 'nullable|in:Julia,Mandelbrot,Libre',
        ]);

        $categorie = $request->query('categorie');

        $fractales = Fractale::with('utilisateur')
            ->withAvg('avis', 'valeur')
            ->filtrerParCategorie($categorie)
            ->latest()
            ->paginate(12)
        ->withQueryString();

        return view('fractales.index', [
            'fractales' => $fractales,
            'categorie' => $categorie,
        ]);

    }

    public function destroy(Fractale $fractale)
    {
        Gate::authorize('delete', $fractale);
        $images = [$fractale->chemin_thubnail, $fractale->chemin_grand];
        $fractale->delete();


        Storage::disk('public')->delete($images);

        return redirect()->route('fractales.index')
            ->with('status', 'La fractale a bien été supprimée !');
    }

}
