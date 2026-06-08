<?php

namespace App\Http\Controllers;

use App\Models\Entite;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Personnel;
use App\Models\Semestre;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class NoteController extends Controller
{
    use AuthorizesRequests;

    // LISTE DES NOTES
    // Accessible : Admin, Personnel, Enseignant, Étudiant

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Note::class);

        /** @var \App\Models\User $user */
        $user  = Auth::user();
        $query = Note::with(['etudiant', 'matiere', 'saisiPar']);

        // Enseignant → uniquement les notes de ses matières
        if ($user->isEnseignant()) {
            $query->whereHas('matiere', fn ($q) => $q->where('enseignant_id', $user->id));
        }

        // Étudiant → uniquement ses propres notes
        if ($user->isEtudiant()) {
            $query->whereHas('etudiant', fn ($q) => $q->where('user_id', $user->id));
        }

        // Filtres optionnels
        if ($request->filled('matiere_id'))       $query->where('matiere_id',       $request->input('matiere_id'));
        if ($request->filled('annee_academique'))  $query->where('annee_academique', $request->input('annee_academique'));
        if ($request->filled('session'))           $query->where('session',          $request->input('session'));

        $notes    = $query->orderByDesc('created_at')->paginate(30)->withQueryString();
        $matieres = $user->isEnseignant()
            ? Matiere::where('enseignant_id', $user->id)->orderBy('nom')->get()
            : Matiere::orderBy('nom')->get();

        return view('notes.index', compact('notes', 'matieres'));
    }


    // PARCOURS DE SAISIE : Entité → Filière → Matière → Saisie
    // Accessible : Admin et Personnel uniquement

    /**
     * ÉTAPE 1 — Choisir l'entité académique
     */
    public function choisirEntite(): View
    {
        $this->autoriserSaisie();

        $entites = Entite::withCount('filieres')
            ->orderBy('nom')
            ->get();

        return view('notes.choisir-entite', compact('entites'));
    }

    /**
     * ÉTAPE 2 — Choisir la filière dans une entité
     */
    public function choisirFiliere(Entite $entite): View
    {
        $this->autoriserSaisie();

        $filieres = Filiere::where('entite_id', $entite->id)
            ->withCount('matieres')
            ->orderBy('nom')
            ->get();

        return view('notes.choisir-filiere', compact('entite', 'filieres'));
    }

    /**
     * ÉTAPE 3 — Choisir la matière dans une filière
     */
    public function choisirMatiere(Entite $entite, Filiere $filiere, Request $request): View
    {
        $this->autoriserSaisie();

        abort_unless($filiere->entite_id === $entite->id, 404, 'Cette filière n\'appartient pas à cette entité.');

        $semestreId = $request->input('semestre_id');
        $semestres  = Semestre::orderBy('nom')->get();

        $matieres = Matiere::where('filiere_id', $filiere->id)
            ->when($semestreId, fn ($q) => $q->where('semestre_id', $semestreId))
            ->with(['enseignant', 'semestre'])
            ->withCount(['notes as notes_count'])
            ->orderBy('nom')
            ->get();

        return view('notes.choisir-matiere', compact(
            'entite', 'filiere', 'matieres', 'semestres', 'semestreId'
        ));
    }

    /**
     * ÉTAPE 4 — Page de saisie des notes pour une matière
     *
     * Logique session :
     * - Session normale    : tous les étudiants inscrits, sauf ceux déjà admis (>= 10)
     * - Session rattrapage : uniquement les ajournés (note normale < 10)
     *   dont les notes de session normale sont déjà VALIDÉES
     */
    public function saisieParMatiere(Matiere $matiere, Request $request): View|RedirectResponse
    {
        $this->autoriserSaisie();

        $anneeAcademique = (string) $request->input('annee', \App\Models\Parametre::anneeAcademique());
        $session         = (string) $request->input('session', \App\Models\Parametre::get('session_active', 'normale'));
        $semestreId = $request->input('semestre_id') ?? $matiere->semestre_id;

        // ── Bloquer si notes déjà validées pour cette matière/année/session ──
        $dejaValidees = Note::where('matiere_id', $matiere->id)
            ->where('annee_academique', $anneeAcademique)
            ->where('session', $session)
            ->whereNotNull('validee');

        if ($semestreId) {
            $dejaValidees->where('semestre_id', $semestreId);
        }

        $notesValidees = $dejaValidees->exists();

        // ── Pour le rattrapage : tous les inscrits SAUF ceux admis en normale (>= 10) ──
        $etudiantsAjournesIds = [];
        if ($session === 'rattrapage') {

            $tousInscrits = Etudiant::whereHas('inscriptions', function ($q) use ($matiere) {
                $q->where('filiere_id', $matiere->filiere_id)
                    ->whereIn('statut', ['en_attente', 'valide']);
            })->pluck('id')->toArray();

            $dejaAdmisIds = Note::where('matiere_id', $matiere->id)
                ->where('annee_academique', $anneeAcademique)
                ->where('session', 'normale')
                ->where('note', '>=', 10)
                ->pluck('etudiant_id')
                ->toArray();

            $etudiantsAjournesIds = array_values(array_diff($tousInscrits, $dejaAdmisIds));

            if (empty($etudiantsAjournesIds)) {
                return redirect()->route('notes.choisir-matiere', [
                    $matiere->filiere->entite_id,
                    $matiere->filiere_id,
                ])->with('warning', 'Tous les étudiants ont validé la session normale. Aucun rattrapage nécessaire.');
            }
        }

        // ── Requête étudiants inscrits dans la filière ──
        // Session normale → tous les inscrits sans exception
        $query = Etudiant::whereHas('inscriptions', function ($q) use ($matiere) {
            $q->where('filiere_id', $matiere->filiere_id)
                ->whereIn('statut', ['en_attente', 'valide']);
        });
        // Session rattrapage → uniquement les ajournés
        // Session rattrapage → exclure seulement ceux admis en normale (>= 10)
        if ($session === 'rattrapage' && !empty($etudiantsAjournesIds)) {
            $query->whereIn('id', $etudiantsAjournesIds);
        }

        // Charger les notes existantes pour pré-remplir le formulaire
        $etudiants = $query->with([
            'notes' => function ($q) use ($matiere, $anneeAcademique, $session, $semestreId) {
                $q->where('matiere_id', $matiere->id)
                    ->where('annee_academique', $anneeAcademique)
                    ->where('session', $session);
                if ($semestreId) $q->where('semestre_id', $semestreId);
            },
            'notesNormales' => function ($q) use ($matiere, $anneeAcademique, $semestreId) {
                $q->where('matiere_id', $matiere->id)
                    ->where('annee_academique', $anneeAcademique)
                    ->where('session', 'normale');
                if ($semestreId) $q->where('semestre_id', $semestreId);
            },
        ])
            ->orderBy('nom')
            ->get();

        $filiere   = $matiere->filiere;
        $semestres = Semestre::where('filiere_id', $matiere->filiere_id)
            ->orderBy('nom')
            ->get();
        return view('notes.saisie', compact(
            'matiere',
            'etudiants',
            'anneeAcademique',
            'session',
            'filiere',
            'semestreId',
            'semestres',
            'notesValidees'
        ));
    }

    // ENREGISTREMENT DES NOTES

    public function enregistrerNotes(Request $request, Matiere $matiere): RedirectResponse
    {
        $this->autoriserSaisie();
        $semestreId = $request->input('semestre_id') ?? $matiere->semestre_id;

        $request->validate([
            'annee_academique' => ['required', 'string'],
            'session'          => ['required', 'in:normale,rattrapage'],
            'semestre_id'      => ['nullable', 'integer', 'exists:semestres,id'],
            'notes'            => ['required', 'array'],
            'notes.*'          => ['nullable', 'numeric', 'min:0', 'max:20'],
        ]);

        // FIX : utiliser l'id du personnel, pas du user
        $personnelId  = Auth::user()->personnel?->id;
        $sauvegardees = 0;
        $erreurs      = [];
        $ignores      = 0;

        foreach ($request->notes as $etudiantId => $valeur) {
            // Ignorer les cases vides
            if ($valeur === null || $valeur === '') {
                continue;
            }

            // Règle métier : ne pas saisir rattrapage si déjà admis en normale validée
            if ($request->input('session') === 'rattrapage') {
                $noteNormaleValidee = Note::where('etudiant_id', $etudiantId)
                    ->where('matiere_id', $matiere->id)
                    ->where('annee_academique', $request->input('annee_academique'))
                    ->where('session', 'normale')
                    //->whereNotNull('validee')
                    ->value('note');

                if ($noteNormaleValidee !== null && $noteNormaleValidee >= 10) {
                    $ignores++;
                    $erreurs[] = "Étudiant #{$etudiantId} ignoré : déjà admis en session normale ({$noteNormaleValidee}/20).";
                    continue;
                }
            }

            try {
                Note::updateOrCreate(
                    [
                        'etudiant_id'      => $etudiantId,
                        'matiere_id'       => $matiere->id,
                        'semestre_id'      => $semestreId,
                        'annee_academique' => $request->input('annee_academique'),
                        'session'          => $request->input('session'),
                    ],
                    [
                        'note'      => $valeur,
                        'saisi_par' => $personnelId, // FIX : personnel_id
                        'validee'   => null,         // null = non validée, modifiable
                    ]
                );
                $sauvegardees++;
            } catch (\Exception $e) {
                $erreurs[] = "Étudiant #{$etudiantId} : " . $e->getMessage();
            }
        }

        $message = "{$sauvegardees} note(s) enregistrée(s).";
        if ($ignores > 0)      $message .= " {$ignores} ignorée(s) (déjà admis).";
        if (!empty($erreurs))  $message .= ' Erreurs : ' . implode(', ', $erreurs);

        return redirect()->back()->with('success', $message);
    }

    // VALIDATION DES NOTES
    // Une fois validées, les notes ne peuvent plus être modifiées


    public function valider(Matiere $matiere, Request $request): RedirectResponse
    {
        $this->autoriserSaisie();

        $request->validate([
            'annee_academique' => ['required', 'string'],
            'session'          => ['required', 'in:normale,rattrapage'],
            'semestre_id'      => ['nullable', 'integer', 'exists:semestres,id'],
        ]);

        $anneeAcademique = (string) $request->input('annee', \App\Models\Parametre::anneeAcademique());
        $session         = (string) $request->input('session', \App\Models\Parametre::get('session_active', 'normale'));
        $semestreId      = $request->input('semestre_id') ?? $matiere->semestre_id;

        $note = Note::where('matiere_id', $matiere->id)
            ->where('annee_academique', $anneeAcademique)
            ->where('session', $session)
            ->when($semestreId, fn($q) => $q->where('semestre_id', $semestreId))
            ->firstOrFail();

        $this->authorize('valider', $note);

        // ── Session normale : tous les inscrits doivent avoir une note ──
        if ($session === 'normale') {
            $etudiantsSansNote = Etudiant::whereHas('inscriptions', function ($q) use ($matiere) {
                $q->where('filiere_id', $matiere->filiere_id)
                  ->whereIn('statut', ['en_attente', 'valide']);
            })
            ->whereDoesntHave('notes', function ($q) use ($matiere, $anneeAcademique,$semestreId) {
                $q->where('matiere_id', $matiere->id)
                  ->where('annee_academique', $anneeAcademique)
                  ->where('session', 'normale')
                ->when($semestreId, fn($q) => $q->where('semestre_id', $semestreId));
            })
            ->count();

        }

        // ── Session rattrapage : tous les ajournés doivent avoir un rattrapage ──
        if ($session === 'rattrapage') {
            $ajournesIds = Note::where('matiere_id', $matiere->id)
                ->where('annee_academique', $anneeAcademique)
                ->where('session', 'normale')
                ->whereNotNull('validee')
                ->when($semestreId, fn($q) => $q->where('semestre_id', $semestreId))
                ->where('note', '<', 10)
                ->pluck('etudiant_id');

            $ajourneSansRattrapage = $ajournesIds->filter(function ($etudiantId) use ($matiere, $anneeAcademique) {
                return !Note::where('etudiant_id', $etudiantId)
                    ->where('matiere_id', $matiere->id)
                    ->where('annee_academique', $anneeAcademique)
                    ->where('session', 'rattrapage')
                    ->exists();
            })->count();

            if ($ajourneSansRattrapage > 0) {
                return redirect()->back()
                    ->with('warning', "{$ajourneSansRattrapage} ajourné(s) sans note de rattrapage. Complétez avant de valider.");
            }
        }

        // ── FIX : Marquer avec now() au lieu de true ──
        Note::where('matiere_id', $matiere->id)
            ->where('annee_academique', $anneeAcademique)
            ->where('session', $session)
            ->when($semestreId, fn($q) => $q->where('semestre_id', $semestreId))
            ->update(['validee' => now()]);

        return redirect()->route('notes.choisir-matiere', [
            $matiere->filiere->entite_id,
            $matiere->filiere_id,
        ])->with('success', ' Notes validées définitivement. Elles ne peuvent plus être modifiées.');
    }

    // CRUD STANDARD

    public function show(Note $note): View
    {
        $this->authorize('view', $note);
        $note->load(['etudiant.user', 'matiere', 'saisiPar']);

        return view('notes.show', compact('note'));
    }

    public function edit(Note $note): View|RedirectResponse
    {
        $this->authorize('update', $note);

        if ($note->validee) {
            return redirect()->back()
                ->with('error', 'Cette note est validée et ne peut plus être modifiée.');
        }

        $note->load(['etudiant', 'matiere']);

        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note): RedirectResponse
    {
        $this->authorize('update', $note);

        if ($note->validee) {
            return redirect()->back()
                ->with('error', 'Cette note est validée et ne peut plus être modifiée.');
        }

        $validated = $request->validate([
            'note' => ['required', 'numeric', 'min:0', 'max:20'],
        ]);

        $note->update([
            'note'      => $validated['note'],
            'saisi_par' => Auth::user()->personnel?->id, // FIX : personnel_id
        ]);

        return redirect()->route('notes.show', $note)
            ->with('success', 'Note mise à jour avec succès.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        $this->authorize('delete', $note);
        $note->delete();

        return redirect()->route('notes.choisir-entite')
            ->with('success', 'Note supprimée.');
    }

    // CONTESTATION D'UNE NOTE
    // Accessible : Étudiant uniquement

    public function contester(Note $note, Request $request): RedirectResponse
    {
        $this->authorize('contester', $note);

        $request->validate([
            'motif' => ['required', 'string', 'max:500'],
        ]);

        $note->update([
            'contestee'     => true,
            'motif_contest' => $request->input('motif'),
            'contestee_le'  => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Contestation enregistrée. L\'administration en sera informée.');
    }

    // STATISTIQUES D'UNE MATIÈRE

    public function statistiques(Matiere $matiere, Request $request): View|RedirectResponse
    {
        $this->authorize('update', $matiere);

        $anneeAcademique = (string) $request->input('annee', \App\Models\Parametre::anneeAcademique());
        $session         = (string) $request->input('session', \App\Models\Parametre::get('session_active', 'normale'));
        $notes = Note::where('matiere_id', $matiere->id)
            ->where('annee_academique', $anneeAcademique)
            ->where('session', $session)
            ->pluck('note');

        if ($notes->isEmpty()) {
            return redirect()->back()->with('warning', 'Aucune note disponible pour cette période.');
        }

        $total = $notes->count();
        $admis = $notes->filter(fn ($n) => $n >= 10)->count();

        $stats = [
            'total'        => $total,
            'moyenne'      => round($notes->avg(), 2),
            'minimum'      => $notes->min(),
            'maximum'      => $notes->max(),
            'admis'        => $admis,
            'ajournes'     => $total - $admis,
            'tauxReussite' => round($admis / $total * 100, 1),
            'tranches'     => [
                '0-5'   => $notes->filter(fn ($n) => $n >= 0  && $n < 5)->count(),
                '5-10'  => $notes->filter(fn ($n) => $n >= 5  && $n < 10)->count(),
                '10-15' => $notes->filter(fn ($n) => $n >= 10 && $n < 15)->count(),
                '15-20' => $notes->filter(fn ($n) => $n >= 15 && $n <= 20)->count(),
            ],
        ];

        return view('notes.statistiques', compact('matiere', 'stats', 'anneeAcademique', 'session'));
    }

    // HELPERS PRIVÉS

    private function autoriserSaisie(): void
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user || (!$user->isAdmin() && !$user->isPersonnel())) {
            abort(403, 'Seuls les administrateurs et le personnel peuvent saisir des notes.');
        }
    }

}