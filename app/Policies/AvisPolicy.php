<?php

namespace App\Policies;

use App\Models\Avis;
use App\Models\Fractale;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AvisPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Avis $avis): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Fractale $fractale): bool
    {
        return $user->id !== $fractale->user_id;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Avis $avis): bool
    {
        return $user->id === $avis->user_id || $user->is_admin;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Avis $avis): bool
    {
        return $user->id === $avis->user_id || $user->is_admin;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Avis $avis): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Avis $avis): bool
    {
        return false;
    }

    public function before(User $user, string $ability): ?bool
    {
        if ($user->is_admin && in_array($ability, ['update', 'delete'])) {
            return true;
        }
        return null;
    }


}
