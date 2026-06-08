<?php

namespace App\Policies;

use App\Models\Inscription;
use App\Models\User;

class InscriptionPolicy
{
    
    //L'admin bypass toutes les vérifications.
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }


    // voir la liste des inscriptions 
    public function viewAny(User $user): bool
    {
        return $user->isPersonnel();
    }

    //  voir le détail d'une inscription 
    public function view(User $user, Inscription $inscription): bool
    {
        if ($user->isPersonnel()) {
            return true;
        }

        if ($user->isEnseignant()) {
            // L'enseignant voit les inscriptions liées à ses matières
            return $inscription->matiere->enseignant_id === $user->id;
        }

        if ($user->isEtudiant()) {
            // L'étudiant ne voit que sa propre inscription
            return $inscription->etudiant->user_id === $user->id;
        }

        return false;
    }

    // créer une inscription pour un étudiant 
    public function create(User $user): bool
    {
        // Le personnel peut toujours créer une inscription
        if ($user->isPersonnel()) {
            return true;
        }

        // Un étudiant ne peut créer une nouvelle demande que s'il n'en a pas
        // déjà une en attente
        if ($user->isEtudiant()) {
            return $user->etudiant && ! $user->etudiant->inscriptions()
                ->where('statut', 'en_attente')
                ->exists();
        }

        return false;
    }

    // Peut modifier une inscription 
    public function update(User $user, Inscription $inscription): bool
    {
        return $user->isPersonnel();
    }

    //  supprimer une inscription 
    public function delete(User $user, Inscription $inscription): bool
    {
        return false;
    }

    // restaurer une inscription supprimée 
    public function restore(User $user, Inscription $inscription): bool
    {
        return false;
    }

    // supprimer définitivement une inscription 
    public function forceDelete(User $user, Inscription $inscription): bool
    {
        return false;
    }

    //  valider une inscription 
    public function valider(User $user, Inscription $inscription): bool
    {
        // Ne peut pas valider une inscription déjà validée
        if ($inscription->validee) {
            return false;
        }

        return $user->isPersonnel();
    }

    // rejeter une inscription 
    public function rejeter(User $user, Inscription $inscription): bool
    {
        // Ne peut pas rejeter une inscription déjà traitée
        if ($inscription->validee || $inscription->rejetee) {
            return false;
        }

        return $user->isPersonnel();
    }

    // exporter la liste des inscriptions 
    public function exporter(User $user): bool
    {
        return $user->isPersonnel();
    }

    // voir les statistiques d'inscription 
    public function voirStatistiques(User $user): bool
    {
        return $user->isPersonnel();
    }
}