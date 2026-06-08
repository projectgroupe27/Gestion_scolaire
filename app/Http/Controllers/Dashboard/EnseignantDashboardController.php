<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Matiere;
use App\Models\Note;
use App\Traits\CalculAnneeAcademique;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EnseignantDashboardController extends Controller
{
    use CalculAnneeAcademique;

    public function index(): View
    {
        $enseignant = Auth::user()->enseignant;
        $annee      = $this->anneeEnCours();

        $matieres = $enseignant->matieres()
            ->with('filiere')
            //->where('actif', true)
            ->get();

        $notesParMatiere = $matieres->map(function (Matiere $matiere) use ($annee) {
            $notes  = Note::where('matiere_id', $matiere->id)
                ->where('annee_academique', $annee)
                ->with('etudiant')
                ->get();

            $total  = $notes->count();
            $moyenne = $total ? round($notes->avg('note'), 2) : null; // ← calculé une seule fois

            return [
                'matiere'         => $matiere,
                'total_etudiants' => $total,
                'moyenne'         => $moyenne,
                'taux_reussite'   => $total
                    ? round($notes->where('note', '>=', 10)->count() / $total * 100, 1)
                    : null,
            ];
        });

        // Réutilise les données déjà chargées, sans requête supplémentaire
        $matieresSansNotes = $notesParMatiere
            ->filter(fn ($item) => $item['total_etudiants'] === 0)
            ->pluck('matiere');

        return view('enseignants.dashboard', compact(
            'matieres',
            'notesParMatiere',
            'matieresSansNotes',
            'annee'
        ));
    }
}