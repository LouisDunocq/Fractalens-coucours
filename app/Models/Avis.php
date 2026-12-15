<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'fractale_id', 'valeur', 'avis'])]
class Avis extends Model
{
    // Laravel devinerait "avises" comme nom de table
    protected $table = 'avis';

    // A rating is given by a user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fractale(): BelongsTo
    {
        return $this->belongsTo(Fractale::class);
    }
}
