<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Inscription;
use App\Models\Note;
use App\Traits\CalculAnneeAcademique;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PersonnelDashboardController extends Controller
{
    use CalculAnneeAcademique;

    public function index(): View
    {
        $user  = Auth::user();
        $personnel = $user->personnel;
        $annee = $this->anneeEnCours();

        // -- Inscriptions --
        $inscriptionsAujourdhui = Inscription::with(['etudiant', 'filiere'])
            ->whereDate('created_at', today())
            ->latest()
            ->get();

        // Total réel stocké une seule fois, réutilisé dans $stats
        $totalEnAttente = Inscription::where('annee_academique', $annee)
            ->where('statut', 'en_attente')
            ->count();

        $inscriptionsEnAttente = Inscription::with(['etudiant', 'filiere'])
            ->where('annee_academique', $annee)
            ->where('statut', 'en_attente')
            ->latest()
            ->limit(20)
            ->get();

        // -- Notes saisies par ce personnel --
        $totalNotesSaisies = Note::where('saisi_par', $user->id)
            ->where('annee_academique', $annee)
            ->count();

        $dernieresNotes = Note::where('saisi_par', $user->id)
            ->where('annee_academique', $annee)
            ->with(['etudiant', 'matiere'])
            ->latest()
            ->limit(15)
            ->get();

        $stats = [
            'inscriptions_aujourd_hui'  => $inscriptionsAujourdhui->count(), // collection déjà chargée
            'inscriptions_en_attente'   => $totalEnAttente,                  // ← réutilisé, pas de 2e requête
            'total_inscriptions_annee'  => Inscription::where('annee_academique', $annee)->count(),
            'notes_saisies_aujourd_hui' => Note::where('saisi_par', $user->id)
                                            ->whereDate('created_at', today())
                                            ->count(),
            'total_notes_saisies'       => $totalNotesSaisies,               // ← réutilisé
        ];

        return view('personnels.dashboard', compact(
            'user',
            'stats',
            'inscriptionsAujourdhui', 
            'inscriptionsEnAttente',
            'dernieresNotes',
            'annee',
            'personnel'
        ));
    }
}