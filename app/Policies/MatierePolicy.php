<?php

namespace App\Policies;

use App\Models\Matiere;
use App\Models\User;

class MatierePolicy
{
  
    // L'admin bypass toutes les vérifications automatiquement.
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    // voir la liste des matières 
    public function viewAny(User $user): bool
    {
        return $user->isAdmin()
            || $user->isEnseignant()
            || $user->isPersonnel();
    }

    // voir le détail d'une matière
    public function view(User $user, Matiere $matiere): bool
    {
        if ($user->isPersonnel()) {
            return true;
        }

        if ($user->isEnseignant()) {
            return $matiere->enseignant_id === $user->enseignant?->id;
        }

        return true;
    }

    // créer une matière 
     
    public function create(User $user): bool
    {
        return false; // Seul l'admin peut créer (before() gère son cas)
    }

    // modifier une matière
     
    public function update(User $user, Matiere $matiere): bool
    {
        return false;
    }

    // supprimer une matière
    public function delete(User $user, Matiere $matiere): bool
    {
        return false; // Seul l'admin peut supprimer (before() gère son cas)
    }

    // restaurer une matière supprimée (soft delete) 
    public function restore(User $user, Matiere $matiere): bool
    {
        return false;
    }

    // supprimer définitivement une matière 
    public function forceDelete(User $user, Matiere $matiere): bool
    {
        return false;
    }

    // saisir des notes pour cette matière 
    
    public function saisirNotes(User $user, Matiere $matiere): bool
    {

        return $user->isPersonnel() || ($user->isEnseignant() && $matiere->enseignant_id === $user->enseignant?->id);
    }

    //  affecter un enseignant à une matière 
    
    public function affecter(User $user, Matiere $matiere): bool
    {
        return false;
    }
}