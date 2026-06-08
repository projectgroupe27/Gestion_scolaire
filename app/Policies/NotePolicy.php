<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    // L'admin bypass toutes les vérifications automatiquement.
    // Retourner null = laisser les autres méthodes décider.
     
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    // voir la liste des notes 
    public function viewAny(User $user): bool
    {
        return $user->isEnseignant()
            || $user->isPersonnel();
    }

    //  voir une note spécifique 
    public function view(User $user, Note $note): bool
    {
        // Personnel peut consulter toutes les notes
        if ($user->isPersonnel()) {
            return true;
        }

        if ($user->isEnseignant()) {
            return $note->matiere->enseignant_id === $user->enseignant?->id;
        }

        if ($user->isEtudiant()) {
            return $note->etudiant->user_id === $user->id;
        }

        return false;
    }

    // créer une note 
    public function create(User $user): bool
    {
        
        return $user->isPersonnel();
    }

    // modifier une note
    public function update(User $user, Note $note): bool
    {
        if ($user->isPersonnel()) {
            return $note->saisi_par === $user->id;
        }

        return false;
    }

    // supprimer une note 
    public function delete(User $user, Note $note): bool
    {   
        if ($user->isPersonnel()) {
            return $note->matiere->personnel_id === $user->id;
        }

        return false;
    }

    // restaurer une note supprimée (soft delete) 
    public function restore(User $user, Note $note): bool
    {   
        if ($user->isPersonnel()) {
            return $note->matiere->personnel_id === $user->id;
        }
        return false;
    }

    // supprimer définitivement une note 
    public function forceDelete(User $user, Note $note): bool
    {
        if ($user->isPersonnel()) {
            return $note->matiere->personnel_id === $user->id;
        }
        return false;
    }

    // saisir une note pour cette matière spécifique 
    public function saisirNote(User $user, Note $note): bool
    {
        if ($user->isPersonnel()) {
            return $note->matiere->personnel_id === $user->id;
        }

        return false;
    }

    public function valider(User $user, Note $note): bool
    {
        // Personnel peut toujours valider
        if ($user->isPersonnel()) {
            return ! $note->validee;
        }

        // Enseignant : seulement ses propres matières
        if ($user->isEnseignant()) {
            return $note->matiere->enseignant_id === $user->id
                && ! $note->validee;
        }

        return false;
    }
    // Peut contester une note ?
    // Uniquement l'étudiant concerné par la note.
    // Un étudiant ne peut contester que ses propres notes.
    public function contester(User $user, Note $note): bool
    {
        if ($user->isEtudiant()) {
            return $note->etudiant->user_id === $user->id
                && ! $note->contestee; // Ne peut pas contester 2x
        }

        return false;
    }

    /**
     * Peut voir toutes les notes d'une matière ?
     * Admin : toujours (géré par before()).
     * Enseignant : seulement pour ses propres matières.
     * Personnel : toutes les matières (consultation).
     */
    public function viewByMatiere(User $user, Note $note): bool
    {
        if ($user->isPersonnel()) {
            return true;
        }

        if ($user->isEnseignant()) {
            return $note->matiere->enseignant_id === $user->id;
        }

        return false;
    }

    /**
     * Peut exporter les notes (PDF)
     * Admin : toujours (géré par before()).
     * Enseignant : seulement ses matières.
     * Personnel : toutes les matières.
     */
    public function exporter(User $user, Note $note): bool
    {
        if ($user->isPersonnel()) {
            return true;
        }

        if ($user->isEnseignant()) {
            return $note->matiere->enseignant_id === $user->id;
        }

        return false;
    }
}