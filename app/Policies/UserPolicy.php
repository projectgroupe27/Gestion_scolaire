<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{   

    /**
     * L'admin bypass toutes les vérifications.
     * Il peut tout faire sur tous les comptes.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }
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
    public function view(User $user, User $target): bool
    {   
        // Tout utilisateur peut voir son propre compte
        if ($user->id === $target->id) {
            return true;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return false; // Seul l'admin peut créer (géré par before())
    }
    //  créer un compte ADMIN spécifiquement
    // Uniquement un admin existant (géré par before()).

    public function createAdmin(User $user): bool
    {
        return false; // Seul l'admin peut (before() gère son cas)
    }

    public function createEnseignant(User $user): bool
    {
        return false; // Seul l'admin peut (before() gère son cas)
    }

    public function createPersonnel(User $user): bool
    {
        return false; // Seul l'admin peut (before() gère son cas)
    }
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $target): bool
    {
        // Un utilisateur peut mettre à jour son propre compte
        if ($user->id === $target->id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $target): bool
    {
        // On ne peut pas se supprimer soi-même
        if ($user->id === $target->id) {
            return false;
        }
        return false; // Seul l'admin peut (before() gère son cas)
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $target): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, User $target): bool
    {
        return false;
    }

    public function resetPassword(User $user, User $target): bool
    {
        if ($user->isPersonnel() && $target->isEnseignant() && $target->isEtudiant()) {
            return true;
        }

        return false;
    }

    public function suspendre(User $user, User $target): bool
    {
        if ($user->id === $target->id) {
            return false;
        }

        return true; // Seul l'admin peut (before() gère son cas)
    }

    public function viewLogs(User $user, User $target): bool
    {
        return false;
    }
}