<?php

namespace App\Policies;

use App\Models\Etudiant;
use App\Models\User;

class EtudiantPolicy
{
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

    /**
     * Peut voir la liste des étudiants ?
     */
    public function viewAny(User $user): bool
    {
        return $user->isPersonnel()
            || $user->isEnseignant();
    }

    /**
     * Peut voir le profil d'un étudiant ?
     */
    public function view(User $user, Etudiant $etudiant): bool
    {
        if ($user->isPersonnel()) {
            return true;
        }

        // Un étudiant peut voir son propre profil
        if ($user->isEtudiant()) {
            return $etudiant->user_id === $user->id;
        }

        if ($user->isEnseignant()) {
            return $etudiant->inscriptions()
                ->whereHas('filiere.matieres', function ($q) use ($user) {
                    $q->where('enseignant_id', $user->enseignant->id);
                })
                ->exists();
        }

        return true;
    }

    public function create(User $user): bool
    {
        return $user->isPersonnel() || $user->isEtudiant();
    }

    public function update(User $user, Etudiant $etudiant): bool
    {
        if ($user->isPersonnel()) return true;

        // Un étudiant peut modifier son propre profil
        return $user->isEtudiant() && $etudiant->user_id === $user->id;
    }

    /**
     * Peut supprimer un profil étudiant ?
     */
    public function delete(User $user, Etudiant $etudiant): bool
    {
        return false;
    }

    /**
     * Peut restaurer un profil étudiant supprimé ?
     */
    public function restore(User $user, Etudiant $etudiant): bool
    {
        return false;
    }

    /**
     * Peut supprimer définitivement un profil étudiant ?
     */
    public function forceDelete(User $user, Etudiant $etudiant): bool
    {
        return false;
    }

    /**
     * Peut voir le relevé de notes d'un étudiant ?
     */
    public function voirReleve(User $user, Etudiant $etudiant): bool
    {
        if ($user->isPersonnel()) {
            return true;
        }

        if ($user->isEtudiant()) {
            return $etudiant->user_id === $user->id;
        }

        return false;
    }

    /**
     * Peut exporter le relevé de notes (PDF) ?
     */
    public function exporterReleve(User $user, Etudiant $etudiant): bool
    {
        if ($user->isEtudiant()) {
            return $etudiant->user_id === $user->id;
        }

        return false;
    }

    /**
     * Peut voir les statistiques globales des étudiants ?
     */
    public function voirStatistiques(User $user): bool
    {
        return $user->isPersonnel();
    }

    /**
     * Peut rechercher un étudiant par matricule ?
     */
    public function rechercherParMatricule(User $user): bool
    {
        return $user->isPersonnel()
            || $user->isEnseignant();
    }
}