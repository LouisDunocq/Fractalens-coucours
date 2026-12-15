<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Fractale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AvisController extends Controller
{
    public function create(Fractale $fractale)
    {
        Gate::authorize('create', [Avis::class, $fractale]);
        return view('avis.create', ['fractale' => $fractale]);
    }

    public function enregistrer(Request $request, Fractale $fractale)
    {
        Gate::authorize('create', [Avis::class, $fractale]);
        $donnees = $request->validate([
            'valeur' => 'required|numeric|between:0,5',
            'avis' => 'required|string',
        ]);
        auth()->user()->avis()->create([
            'fractale_id' => $fractale->id,
            'valeur' => $donnees['valeur'],
            'avis' => $donnees['avis'],
        ]);
        return redirect()->route('fractales.show', $fractale)
            ->with('status', 'Votre avis a bien été publié !');
    }

    public function edit(Avis $avis)
    {
        Gate::authorize('update', $avis);
        return view('avis.edit', ['avis' => $avis,'fractale' => $avis->fractale]);
    }

    public function update(Request $request, Avis $avis)
    {
        Gate::authorize('update', $avis);
        $donnees = $request->validate([
            'valeur' => 'required|numeric|between:0,5',
            'avis' => 'required|string',
        ]);
        $avis->update($donnees);
        return redirect()->route('fractales.show', $avis->fractale_id)
            ->with('status', 'Votre avis a bien été modifié !');
    }

    public function destroy(Avis $avis)
    {
        Gate::authorize('delete', $avis);
        $fractaleId = $avis->fractale_id;
        $avis->delete();
        return redirect()->route('fractales.show', $fractaleId)
            ->with('status', 'Votre avis a bien été supprimé !');
    }
}
