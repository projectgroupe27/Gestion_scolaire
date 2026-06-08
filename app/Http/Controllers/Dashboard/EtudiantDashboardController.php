<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Traits\CalculAnneeAcademique;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EtudiantDashboardController extends Controller
{
    use CalculAnneeAcademique; 

    public function index(): View
    {
        $user     = Auth::user();
        $annee    = $this->anneeEnCours();
        $etudiant = $user->etudiant;
        
        

        $inscription      = $etudiant?->inscriptionActive;
        $demandeEnAttente = $etudiant?->inscriptions()
            ->where('statut', 'en_attente')
            ->latest()
            ->first();

        $notesRaw = Note::where('etudiant_id', $etudiant?->id)
            ->where('annee_academique', $annee)
            ->with('matiere')
            ->orderBy('matiere_id')
            ->get();

        $notesParMatiere = $notesRaw->map(fn(Note $note) => [
            'matiere'     => $note->matiere?->nom ?? 'N/A',
            'credit'      => $note->matiere?->credit ?? 1,
            'note'        => $note->note,
            'mention'     => $this->getMention($note->note),    // ← note_sur_20 supprimé
            'couleur'     => $this->getCouleurMention($note->note),
        ]);

        
        $moyenne         = $this->calculerMoyenne($notesRaw);
        $mentionGlobale  = $this->getMention($moyenne);
        $notesSaisies    = $notesRaw->count();
        $totalMatieres   = $inscription?->filiere?->matieres()->count() ?? 0;
        $notesManquantes = max(0, $totalMatieres - $notesSaisies);

        return view('etudiants.dashboard', compact(
            'user',
            'etudiant',
            'inscription',
            'demandeEnAttente',
            'moyenne', 
            'mentionGlobale',
            'notesSaisies', 
            'notesManquantes', 
            'notesParMatiere', 
            'totalMatieres',
            'annee'
        ));
    }

    // ─────────────────────────────────────────────────────
    // PRIVÉES
    // ─────────────────────────────────────────────────────

    private function calculerMoyenne(Collection $notes): ?float  // ← typé
    {
        if ($notes->isEmpty()) return null;

        $totalPondere = 0;
        $totalCoeff   = 0;

        foreach ($notes as $note) {
            $coeff         = $note->matiere?->credit ?? 1;
            $totalPondere += $note->note * $coeff;
            $totalCoeff   += $coeff;
        }

        return $totalCoeff > 0 ? round($totalPondere / $totalCoeff, 2) : null;
    }

    private function getMention(?float $note): string
    {
        if ($note === null) return 'N/A';

        return match (true) {
            $note >= 16 => 'Très Bien',
            $note >= 14 => 'Bien',
            $note >= 12 => 'Assez Bien',
            $note >= 10 => 'Passable',
            default     => 'Insuffisant',
        };
    }

    private function getCouleurMention(?float $note): string
    {
        if ($note === null) return 'secondary';

        return match (true) {
            $note >= 16 => 'success',
            $note >= 14 => 'info',
            $note >= 12 => 'primary',
            $note >= 10 => 'warning',
            default     => 'danger',
        };
    }
}