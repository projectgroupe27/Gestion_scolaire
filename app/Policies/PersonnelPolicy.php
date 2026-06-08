<?php

namespace App\Policies;

use App\Models\Personnel;
use App\Models\User;

class PersonnelPolicy
{
    /**
     * Admin bypass toutes les règles.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        return null;
    }

    /**
     * Voir la liste → admin (before) + personnel.
     */
    public function viewAny(User $user): bool
    {
        return $user->isPersonnel();
    }

    /**
     * Voir un profil → le personnel concerné uniquement.
     */
    public function view(User $user, Personnel $personnel): bool
    {
        return $user->id === $personnel->user_id;
    }

    /**
     * Créer → admin uniquement (géré par before()).
     */
    public function create(User $user): bool
    {
        return false; // Seul l'admin peut créer (géré par before())
    }

    

    /**
     * Supprimer → admin uniquement (géré par before()).
     */
    public function delete(User $user, Personnel $personnel): bool
    {
        return false; // Seul l'admin peut supprimer
    }
}