<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Note;
use App\Models\User;
use App\Models\Matiere;
use App\Models\Semestre;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use App\Traits\CalculAnneeAcademique;

class EtudiantController extends Controller
{
    use AuthorizesRequests, CalculAnneeAcademique;

    public function index(Request $request)
    {
        $this->authorize('viewAny', Etudiant::class);

        $query = Etudiant::with(['user', 'inscriptionActive.filiere'])
            ->withCount('notes');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                    ->orWhere('prenom', 'LIKE', "%{$search}%")
                    ->orWhere('matricule', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('filiere_id')) {
            $query->deFiliere($request->filiere_id);
        }

        if ($request->filled('sexe')) {
            $query->where('sexe', $request->sexe);
        }

        $sortBy  = $request->get('sort', 'nom');
        $sortDir = $request->get('direction', 'asc');
        $query->orderBy($sortBy, $sortDir);

        $etudiants = $query->paginate(20)->withQueryString();
        $filieres  = Filiere::orderBy('nom')->get();
        $role      = Auth::user()->role;
        $prefix    = match ($role) {
            'admin'     => 'admin',
            'personnel' => 'personnels',
            'etudiant'  => 'etudiants',
            default     => 'admin',
        };

        return view('etudiants.index', compact('etudiants', 'filieres', 'prefix'));
    }

    public function rechercherParMatricule(Request $request)
    {
        $this->authorize('rechercherParMatricule', Etudiant::class);

        $request->validate(['matricule' => ['required', 'string', 'max:20']]);

        $etudiant = Etudiant::where('matricule', $request->matricule)
            ->with(['user', 'inscriptionActive.filiere'])
            ->first();

        if (! $etudiant) {
            return back()->with('error', 'Aucun étudiant trouvé avec ce matricule.');
        }

        return redirect()->route('etudiants.show', $etudiant);
    }

    public function create()
    {
        $this->authorize('create', Etudiant::class);

        $filieres     = Filiere::orderBy('nom')->get();
        $annees       = [];
        $anneeActuelle = date('Y');

        for ($i = 0; $i < 5; $i++) {
            $debut    = $anneeActuelle + $i;
            $annees[] = "$debut-" . ($debut + 1);
        }

        return view('etudiants.create', compact('filieres', 'annees'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Etudiant::class);

        $validated = $request->validate([
            'prenom'             => ['required', 'string', 'max:100'],
            'nom'                => ['required', 'string', 'max:100'],
            'email'              => ['required', 'email', 'unique:users,email'],
            'password'           => ['required', Password::min(8)->letters()->numbers()],
            'date_naissance'     => ['nullable', 'date', 'before:today'],
            'sexe'               => ['required', 'in:M,F'],
            'telephone'          => ['nullable', 'string', 'max:20'],
            'residence_actuelle' => ['nullable', 'string', 'max:500'],
            'photo'              => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        try {
            $etudiant = DB::transaction(function () use ($request, $validated) {
                $user = User::create([
                    'name'     => ucfirst(strtolower($validated['prenom'])) . ' ' . strtoupper($validated['nom']),
                    'email'    => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role'     => 'etudiant',
                ]);

                $photoNom = 'default.jpg';
                $chemin = 'default.jpg';
                if ($request->hasFile('photo')) {
                    $photoNom = basename($request->file('photo')->store('photos', 'public'));
                }
               

                return Etudiant::create([
                    'user_id'            => $user->id,
                    'matricule'          => Etudiant::genererMatricule(),
                    'prenom'             => ucfirst(strtolower($validated['prenom'])),
                    'nom'                => strtoupper($validated['nom']),
                    'date_naissance'     => $validated['date_naissance'] ?? null,
                    'sexe'               => $validated['sexe'],
                    'telephone'          => $validated['telephone'] ?? null,
                    'residence_actuelle' => $validated['residence_actuelle'] ?? null,
                    'photo'              => $photoNom,
                ]);
            });

            return redirect()->route('etudiants.show', $etudiant)
                ->with('success', 'Étudiant créé avec succès ! Matricule : ' . $etudiant->matricule);

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Une erreur est survenue : ' . $e->getMessage());
        }
    }

    public function show(Etudiant $etudiant)
    {
        $this->authorize('view', $etudiant);

        $etudiant->load(['user', 'inscriptions.filiere', 'notes.matiere']);

        $notesParAnnee    = $etudiant->notes->groupBy('annee_academique');
        $moyennesParAnnee = [];

        foreach ($notesParAnnee as $annee => $notes) {
            $moyennesParAnnee[$annee] = Note::calculerMoyenne($etudiant->id, $annee);
        }

        return view('etudiants.show', compact('etudiant', 'notesParAnnee', 'moyennesParAnnee'));
    }

    public function edit(Etudiant $etudiant)
    {
        $this->authorize('update', $etudiant);
        $etudiant->load('user');
        $filieres = Filiere::orderBy('nom')->get();

        return view('etudiants.edit', compact('etudiant', 'filieres'));
    }

    public function update(Request $request, Etudiant $etudiant)
    {
        $this->authorize('update', $etudiant);

        $validated = $request->validate([
            'prenom'             => ['required', 'string', 'max:100'],
            'nom'                => ['required', 'string', 'max:100'],
            'date_naissance'     => ['nullable', 'date', 'before:today'],
            'sexe'               => ['required', 'in:M,F'],
            'telephone'          => ['nullable', 'string', 'max:20'],
            'residence_actuelle' => ['nullable', 'string', 'max:500'],
            'photo'              => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        try {
            DB::transaction(function () use ($request, $validated, $etudiant) {
                if ($request->hasFile('photo')) {
                    if ($etudiant->photo && $etudiant->photo !== 'default.jpg') {
                        Storage::disk('public')->delete('photos/' . $etudiant->photo);
                    }
                    $validated['photo'] = basename($request->file('photo')->store('photos', 'public'));
                }

                $validated['prenom'] = ucfirst(strtolower($validated['prenom']));
                $validated['nom']    = strtoupper($validated['nom']);

                $etudiant->update($validated);
                $etudiant->user->update(['name' => $validated['prenom'] . ' ' . $validated['nom']]);
            });

            return redirect()->route('etudiants.show', $etudiant)
                ->with('success', 'Profil mis à jour avec succès !');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }

    public function destroy(Etudiant $etudiant)
    {
        $this->authorize('delete', $etudiant);
        $etudiant->delete();

        return redirect()->route('etudiants.index')
            ->with('success', 'Étudiant archivé avec succès.');
    }

    public function restore(int $id)
    {
        $etudiant = Etudiant::withTrashed()->findOrFail($id);
        $this->authorize('restore', $etudiant);
        $etudiant->restore();

        return redirect()->route('etudiants.show', $etudiant)
            ->with('success', 'Étudiant restauré avec succès.');
    }



    public function releveNotes(Etudiant $etudiant, Request $request): Response|RedirectResponse
    {
        $this->authorize('voirReleve', $etudiant);

        $anneeAcademique = (string) $request->input('annee', \App\Models\Parametre::anneeAcademique());
        $semestreId      = $request->input('semestre_id');

        $etudiant->load(['user', 'inscriptions.filiere.departement']);

        $inscription = $etudiant->inscriptions()
            ->where('annee_academique', $anneeAcademique)
            ->with(['filiere.departement'])
            ->latest()
            ->first();
        if (!$inscription) {
            return back()->with('warning', 'Aucune inscription trouvée pour cette année.');
        }


        // ── Vérifier que toutes les matières ont une note ──
        $totalMatieres = Matiere::where(
            'filiere_id',
            $inscription->filiere_id
        )->count();

        $notesSaisies = Note::where('etudiant_id', $etudiant->id)
            ->where('annee_academique', $anneeAcademique)
            ->count();

        if ($notesSaisies < $totalMatieres) {
            return back()->with(
                'warning',
                "Le relevé n'est pas encore disponible. " .
                    "{$notesSaisies}/{$totalMatieres} matière(s) traitée(s)."
            );
        }

        // ── Charger les notes ──
        $notesQuery = Note::where('etudiant_id', $etudiant->id)
            ->where('annee_academique', $anneeAcademique)
            ->with('matiere');


        if ($semestreId) {
            $notesQuery->where('semestre_id', $semestreId);
        }

        $notes = $notesQuery->get()
            ->groupBy('matiere_id')
            ->map(function ($group) {
                $rattrapage = $group->where('session', 'rattrapage')->first();
                $normale = $group->where('session', 'normale')->first();

                return $rattrapage ?? $normale;
            })
            ->values();

        if ($notes->isEmpty()) {
            return back()->with('warning', 'Aucune note disponible pour cette période.');
        }

        $semestre = Semestre::find($semestreId)
            ?? $notes->first()?->semestre
            ?? $notes->first()?->matiere?->semestre;
        $totalCredits = $notes
            ->filter(fn($n) => ($n->note ?? 0) >= 10)
            ->sum(fn($n) => $n->matiere?->credit ?? 0);
        $numeroReleve    = 'L' . date('y') . '-' . date('Y') . '/UAC/FAST/VD/SE/SSE';

        $pdf = Pdf::loadView('notes.releve-pdf', compact(
            'etudiant',
            'notes',
            'inscription',
            'anneeAcademique',
            'totalCredits',
            'semestre',
            'numeroReleve'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('releve_' . $etudiant->matricule . '_' . $anneeAcademique . '.pdf');
    }



    public function attestationInscription(Etudiant $etudiant)
    {
        $this->authorize('exporterReleve', $etudiant);

        $etudiant->load(['user', 'inscriptions.filiere.entite']);

        $inscription = $etudiant->inscriptions()
            ->with(['filiere.entite'])
            ->where('statut', 'actif')
            ->latest()
            ->first();

        if (!$inscription) {
            return redirect()->back()->with('warning', 'Cet étudiant n\'a pas d\'inscription active.');
        }

        $numeroAttestation = 'ATTEST/' . date('Y') . '/' . $etudiant->matricule;

        $pdf = app('dompdf.wrapper')
            ->loadView('etudiants.exports.attestation-inscription', compact('etudiant', 'inscription', 'numeroAttestation'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('attestation_' . $etudiant->matricule . '_' . date('Y') . '.pdf');
    }

    

    // ─────────────────────────────────────────────────────
    // PROFIL ÉTUDIANT (self-service)
    // ─────────────────────────────────────────────────────

    public function profil(): View|RedirectResponse
    {
        $etudiant = Auth::user()->etudiant;

        if (!$etudiant) {
            return redirect()->route('etudiants.dashboard')
                ->with('error', 'Profil introuvable. Soumettez d\'abord une demande d\'inscription.');
        }

        return view('etudiants.profil', compact('etudiant'));
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $etudiant = Auth::user()->etudiant;

        if (!$etudiant) {
            return redirect()->route('etudiants.dashboard')
                ->with('error', 'Profil introuvable.');
        }

        $validated = $request->validate([
            'telephone'          => 'nullable|string|max:20',
            'nationalite'        => 'nullable|string|max:100',
            'residence_actuelle' => 'nullable|string|max:500',
            'photo'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            DB::transaction(function () use ($request, $validated, $etudiant) {
                if ($request->hasFile('photo')) {
                    if ($etudiant->photo && $etudiant->photo !== 'default.jpg') {
                        Storage::disk('public')->delete('photos/' . $etudiant->photo);
                    }
                    $validated['photo'] = basename(
                        $request->file('photo')->store('photos', 'public')
                    );
                }

                $etudiant->update($validated);
            });

            return redirect()->route('etudiants.profil')
                ->with('success', 'Profil mis à jour avec succès.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function cursus(): View|RedirectResponse
    {
        $etudiant = Auth::user()->etudiant;

        if (!$etudiant) {
            return redirect()->route('etudiants.dashboard')
                ->with('error', 'Profil introuvable.');
        }

        $etudiant->load(['inscriptions.filiere', 'notes.matiere']);

        $inscriptions    = $etudiant->inscriptions()->with('filiere')->orderByDesc('annee_academique')->get();
        $notesParAnnee   = $etudiant->notes->groupBy('annee_academique');
        $moyennesParAnnee = [];

        foreach ($notesParAnnee as $annee => $notes) {
            $moyennesParAnnee[$annee] = Note::calculerMoyenne($etudiant->id, $annee);
        }

        $totalCredits = $etudiant->notes
            ->filter(fn($n) => ($n->note ?? 0) >= 10)
            ->sum(fn($n) => $n->matiere?->credit ?? 0);

        return view('etudiants.cursus', compact(
            'etudiant',
            'inscriptions',
            'notesParAnnee',
            'moyennesParAnnee',
            'totalCredits'
        ));
    }

    // CURSUS PDF — Téléchargeable par l'étudiant


    public function cursusPdf(): Response|RedirectResponse
    {
        $etudiant = Auth::user()->etudiant;

        if (!$etudiant) {
            return redirect()->route('etudiants.dashboard')
                ->with('error', 'Profil introuvable.');
        }

        $etudiant->load(['inscriptions.filiere', 'user']);

        // Charger les notes avec la matière explicitement
        $notes = Note::where('etudiant_id', $etudiant->id)
            ->with('matiere')
            ->get();

        // Grouper en Collection Laravel (pas en tableau)
        $notesParAnnee = $notes->groupBy('annee_academique');

        $inscriptions = $etudiant->inscriptions()
            ->with('filiere')
            ->orderByDesc('annee_academique')
            ->get();

        $moyennesParAnnee = [];
        foreach ($notesParAnnee as $annee => $notesAnnee) {
            $moyennesParAnnee[$annee] = Note::calculerMoyenne($etudiant->id, $annee);
        }

        $notesValidees = $etudiant->notes->where('note', '>=', 10);

        $totalCredits = $notesValidees->sum(function ($note) {
            return $note->matiere?->credit ?? 0;
        });

        
        $dateGeneration = now()->format('d/m/Y à H:i');

        $pdf = Pdf::loadView('etudiants.exports.cursus-pdf', compact(
            'etudiant',
            'inscriptions',
            'notesParAnnee',
            'moyennesParAnnee',
            'totalCredits',
            'dateGeneration'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('cursus_' . $etudiant->matricule . '.pdf');
    }
}