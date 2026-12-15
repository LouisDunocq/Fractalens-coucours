<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

// Same type of attribute as in User: mass-assignable fields
#[Fillable([
    'user_id',
    'titre',
    'description',
    'ligne_commande',
    'height',
    'width',
    'auteur',
    'date_creation',
    'categorie',
    'chemin_thubnail',
    'chemin_grand',
])]
class Fractale extends Model
{
    use HasFactory;

    // A fractal belongs to a user (author)
    // We name the relationship "author" to make it more readable in the views.
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // a fractale get many avis
    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class);
    }

    public function scopeFiltrerParCategorie(Builder $query, ?string $categorie): Builder
    {
        if ($categorie) {
            $query->where('categorie', $categorie);
        }

        return $query;
    }


}
