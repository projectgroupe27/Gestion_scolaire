<?php

// Contrôle qui peut gérer les profils enseignants.

namespace App\Policies;

use App\Models\Enseignant;
use App\Models\User;

class EnseignantPolicy
{
    // MÉTHODE GLOBALE

    /**
     * L'admin bypass toutes les vérifications.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    // CRUD STANDARD

    /**
     * Peut voir la liste des enseignants ?
     */
    public function viewAny(User $user): bool
    {
        return $user->isPersonnel();
    }

    /**
     * Peut voir le profil d'un enseignant ?
     */
    public function view(User $user, Enseignant $enseignant): bool
    {
        if ($user->isPersonnel()) {
            return true;
        }

        if ($user->isEnseignant()) {
            return $enseignant->user_id === $user->id;
        }

        return false;
    }

    /**
     * Peut créer un profil enseignant ?
     */
    public function create(User $user): bool
    {
        return $user->isPersonnel();
    }

    /**
     * Peut modifier le profil d'un enseignant ?
     */
    public function update(User $user, Enseignant $enseignant): bool
    {
        if ($user->isPersonnel()) {
            return true;
        }

        if ($user->isEnseignant()) {
            return $enseignant->user_id === $user->id;
        }

        return false;
    }

    /**
     * Peut supprimer un profil enseignant ?
     */
    public function delete(User $user, Enseignant $enseignant): bool
    {
        return false;
    }

    /**
     * Peut restaurer un profil enseignant supprimé ?
     */
    public function restore(User $user, Enseignant $enseignant): bool
    {
        return false;
    }

    /**
     * Peut supprimer définitivement un profil enseignant ?
     */
    public function forceDelete(User $user, Enseignant $enseignant): bool
    {
        return false;
    }

    // MÉTHODES MÉTIER SPÉCIFIQUES

    /**
     * Peut affecter un enseignant à une matière ?.
     */
    public function affecter(User $user, Enseignant $enseignant): bool
    {
        return $user->isPersonnel();
    }

    /**
     * Peut retirer un enseignant d'une matière ?.
     */
    public function desaffecter(User $user, Enseignant $enseignant): bool
    {
        return $user->isPersonnel();
    }

    /**
     * Peut voir les matières d'un enseignant ?
     */
    public function voirMatieres(User $user, Enseignant $enseignant): bool
    {
        if ($user->isPersonnel()) {
            return true;
        }

        if ($user->isEnseignant()) {
            return $enseignant->user_id === $user->id;
        }

        return true;
    }

    /**
     * Peut voir les notes saisies par un personnel ?
     */
    public function voirNotesSaisies(User $user, Enseignant $enseignant): bool
    {
        if ($user->isPersonnel()) {
            return true;
        }

        if ($user->isEnseignant()) {
            return $enseignant->user_id === $user->id;
        }

        return true;
    }

    /**
     * Peut exporter le profil ou le rapport d'activité d'un enseignant ?
     */
    public function exporter(User $user, Enseignant $enseignant): bool
    {
        if ($user->isPersonnel()) {
            return false;
        }

        if ($user->isEnseignant()) {
            return $enseignant->user_id === $user->id;
        }

        return false;
    }
}