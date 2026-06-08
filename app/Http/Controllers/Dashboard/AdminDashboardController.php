<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Departement;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Inscription;
use App\Models\Note;
use App\Models\Entite;
use App\Models\Personnel;
use App\Models\User;
use App\Traits\CalculAnneeAcademique;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    use CalculAnneeAcademique;

    public function index(): View
    {
        $user  = Auth::user();
        $annee = $this->anneeEnCours();

        $stats = [
            'total_etudiants'         => Etudiant::count(),
            'etudiants_actifs'        => Inscription::where('annee_academique', $annee)
                                            ->where('statut', 'valide')
                                            ->distinct('etudiant_id')
                                            ->count('etudiant_id'),
            'total_filieres'          => Filiere::count(),
            'total_entites'           => Entite::count(),
            'total_departements'      => Departement::count(),
            'total_personnels'        => Personnel::count(),
            'inscriptions_annee'      => Inscription::where('annee_academique', $annee)->count(),
            'inscriptions_en_attente' => Inscription::where('annee_academique', $annee)
                                            ->where('statut', 'en_attente')
                                            ->count(),
            'total_enseignants'       => User::where('role', 'enseignant')->count(),
            'taux_reussite'           => $this->calculerTauxReussite($annee),
            'comptes_actifs'          => User::where('statut_compte', 'actif')->count(),
            'comptes_inactifs'        => User::where('statut_compte', 'inactif')->count(),
            'comptes_suspendus'       => User::where('statut_compte', 'suspendu')->count(),
        ];

        $repartitionFilieres = DB::table('inscriptions')
            ->join('filieres', 'inscriptions.filiere_id', '=', 'filieres.id')
            ->select('filieres.id', 'filieres.nom', DB::raw('COUNT(*) as total'))
            ->where('inscriptions.annee_academique', $annee)
            ->where('inscriptions.statut', 'valide') // ← corrigé : 'actif' n'existe pas
            ->groupBy('filieres.id', 'filieres.nom')
            ->orderByDesc('total')
            ->get();

        $dernieresInscriptions = Inscription::with(['etudiant', 'filiere'])
            ->latest()
            ->limit(10)
            ->get();

        $evolutionMensuelle = DB::table('inscriptions')
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as mois"),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('mois')
            ->orderBy('mois')
            ->get();

        $alertes = $this->genererAlertes($annee);

        return view('admin.dashboard', compact(
            'user', 'stats', 'repartitionFilieres',
            'dernieresInscriptions', 'evolutionMensuelle', 'alertes', 'annee'
        ));
    }

    // ─────────────────────────────────────────────────────
    // PRIVÉES
    // ─────────────────────────────────────────────────────

    private function calculerTauxReussite(string $annee): float
    {
        $total = Note::where('annee_academique', $annee)->count();

        if ($total === 0) return 0.0;

        $reussies = Note::where('annee_academique', $annee)
            ->where('note', '>=', 10)
            ->count();

        return round(($reussies / $total) * 100, 1);
    }

    private function genererAlertes(string $annee): array
    {
        $alertes = [];

        $enAttente = Inscription::where('annee_academique', $annee)
            ->where('statut', 'en_attente')
            ->count();

        if ($enAttente > 0) {
            $alertes[] = [
                'type'    => 'warning',
                'message' => "{$enAttente} inscription(s) en attente de validation.",
            ];
        }

        return $alertes;
    }
}