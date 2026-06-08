<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use App\Models\Departement;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\User;
use App\Models\Etudiant;
use App\Traits\CalculAnneeAcademique;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class EnseignantController extends Controller
{
    use AuthorizesRequests, CalculAnneeAcademique;

    // LISTE

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Enseignant::class);

        $query = Enseignant::with(['user', 'departement'])
            ->withCount('matieres');

        // Recherche
        if ($request->filled('search')) {
            $query->recherche($request->search);
        }

        // Filtre par grade
        if ($request->filled('grade')) {
            $query->duGrade($request->grade);
        }

        // Filtre par département
        if ($request->filled('departement_id')) {
            $query->duDepartement($request->departement_id);
        }

        $enseignants  = $query->orderBy('nom')->paginate(20)->withQueryString();
        $departements = Departement::orderBy('nom')->get();
        $grades       = Enseignant::GRADES;

        return view('enseignants.index', compact('enseignants', 'departements', 'grades'));
    }

    
    // SHOW

    public function show(Enseignant $enseignant): View
    {
        $this->authorize('view', $enseignant);

        $annee = $this->anneeEnCours();

        $enseignant->load(['user', 'departement', 'matieres.filiere', 'matieres.semestre']);

        // Stats par matière
        $statsParMatiere = $enseignant->matieres->map(function (Matiere $matiere) use ($annee) {
            $notes  = Note::where('matiere_id', $matiere->id)
                ->where('annee_academique', $annee)
                ->get();
            $total  = $notes->count();
            $admis  = $notes->where('note', '>=', 10)->count();

            return [
                'matiere'       => $matiere,
                'total'         => $total,
                'moyenne'       => $total ? round($notes->avg('note'), 2) : null,
                'taux_reussite' => $total ? round($admis / $total * 100, 1) : null,
                'admis'         => $admis,
                'ajournes'      => $total - $admis,
            ];
        });

        return view('enseignants.show', compact('enseignant', 'statsParMatiere', 'annee'));
    }

    // CREATE / STORE

    public function create(): View
    {
        $this->authorize('create', Enseignant::class);

        $departements = Departement::orderBy('nom')->get();
        $grades       = Enseignant::GRADES;

        return view('enseignants.create', compact('departements', 'grades'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Enseignant::class);

        $validated = $request->validate([
            'prenom'           => ['required', 'string', 'max:255'],
            'nom'              => ['required', 'string', 'max:255'],
            'email'            => ['required', 'email', 'unique:users,email'],
            'password'         => ['required', 'string', 'min:8'],
            'sexe'             => ['required', 'in:M,F'],
            'telephone'        => ['nullable', 'string', 'max:20'],
            'grade_enseignant' => ['required', 'in:Assistant,Docteur,Professeur'],
            'departement_id'   => ['nullable', 'exists:departements,id'],
        ]);

        try {
            $enseignant = DB::transaction(function () use ($validated) {
                $prenom = ucfirst(strtolower($validated['prenom']));
                $nom    = strtoupper($validated['nom']);

                // Créer le compte user
                $user = User::create([
                    'name'     => $prenom . ' ' . $nom,
                    'email'    => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role'     => 'enseignant',
                ]);

                // Créer le profil enseignant
                return $user->enseignant()->create([
                    'nom'              => $nom,
                    'prenom'           => $prenom,
                    'email'            => $validated['email'],
                    'sexe'             => $validated['sexe'],
                    'telephone'        => $validated['telephone'] ?? null,
                    'grade_enseignant' => $validated['grade_enseignant'],
                    'departement_id'   => $validated['departement_id'] ?? null,
                ]);
            });

            return redirect()->route('enseignants.show', $enseignant)
                ->with('success', 'Enseignant créé avec succès.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    // EDIT / UPDATE

    public function edit(Enseignant $enseignant): View
    {
        $this->authorize('update', $enseignant);

        $departements = Departement::orderBy('nom')->get();
        $grades       = Enseignant::GRADES;

        return view('enseignants.edit', compact('enseignant', 'departements', 'grades'));
    }

    public function update(Request $request, Enseignant $enseignant): RedirectResponse
    {
        $this->authorize('update', $enseignant);

        $validated = $request->validate([
            'prenom'           => ['required', 'string', 'max:255'],
            'nom'              => ['required', 'string', 'max:255'],
            'email'            => ['required', 'email', 'unique:users,email,' . $enseignant->user_id],
            'sexe'             => ['required', 'in:M,F'],
            'telephone'        => ['nullable', 'string', 'max:20'],
            'grade_enseignant' => ['required', 'in:Assistant,Docteur,Professeur'],
            'departement_id'   => ['nullable', 'exists:departements,id'],
        ]);

        try {
            DB::transaction(function () use ($validated, $enseignant) {
                $prenom = ucfirst(strtolower($validated['prenom']));
                $nom    = strtoupper($validated['nom']);

                $enseignant->update([
                    'nom'              => $nom,
                    'prenom'           => $prenom,
                    'email'            => $validated['email'],
                    'sexe'             => $validated['sexe'],
                    'telephone'        => $validated['telephone'] ?? null,
                    'grade_enseignant' => $validated['grade_enseignant'],
                    'departement_id'   => $validated['departement_id'] ?? null,
                ]);

                $enseignant->user?->update([
                    'name'  => $prenom . ' ' . $nom,
                    'email' => $validated['email'],
                ]);
            });

            return redirect()->route('enseignants.show', $enseignant)
                ->with('success', 'Enseignant mis à jour avec succès.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    // DESTROY

    public function destroy(Enseignant $enseignant): RedirectResponse
    {
        $this->authorize('delete', $enseignant);

        DB::transaction(function () use ($enseignant) {
            $enseignant->user?->delete();
            $enseignant->delete();
        });

        return redirect()->route('enseignants.index')
            ->with('success', 'Enseignant supprimé.');
    }

    // ÉTUDIANTS D'UN ENSEIGNANT
    // Via inscriptions dans ses filières + notes dans ses matières

    public function etudiants(Enseignant $enseignant, Request $request): View
    {
        $this->authorize('view', $enseignant);

        $annee = $request->input('annee', $this->anneeEnCours());

        $enseignant->load(['matieres.filiere']);

        // IDs des filières de l'enseignant
        $filiereIds = $enseignant->matieres->pluck('filiere_id')->unique()->filter();

        // IDs des matières de l'enseignant
        $matiereIds = $enseignant->matieres->pluck('id');

        // Étudiants inscrits dans ses filières
        $etudiantsInscrits = Etudiant::whereHas('inscriptions', function ($q) use ($filiereIds, $annee) {
            $q->whereIn('filiere_id', $filiereIds)
              ->where('annee_academique', $annee)
              ->whereIn('statut', ['en_attente', 'valide']);
        })
        ->with(['inscriptions' => function ($q) use ($filiereIds, $annee) {
            $q->whereIn('filiere_id', $filiereIds)
              ->where('annee_academique', $annee)
              ->with('filiere');
        }])
        ->get()
        ->keyBy('id');

        // Étudiants ayant une note dans ses matières
        $etudiantsNotes = Etudiant::whereHas('notes', function ($q) use ($matiereIds, $annee) {
            $q->whereIn('matiere_id', $matiereIds)
              ->where('annee_academique', $annee);
        })
        ->with(['notes' => function ($q) use ($matiereIds, $annee) {
            $q->whereIn('matiere_id', $matiereIds)
              ->where('annee_academique', $annee)
              ->with('matiere');
        }])
        ->get()
        ->keyBy('id');

        // Fusionner les deux listes (union)
        $etudiants = $etudiantsInscrits->union($etudiantsNotes)->sortBy('nom');

        // Filtre recherche
        if ($request->filled('search')) {
            $search    = strtolower($request->search);
            $etudiants = $etudiants->filter(function ($e) use ($search) {
                return str_contains(strtolower($e->nom),    $search)
                    || str_contains(strtolower($e->prenom), $search)
                    || str_contains(strtolower($e->matricule ?? ''), $search);
            });
        }

        // Filtre par filière
        if ($request->filled('filiere_id')) {
            $filiereId = $request->filiere_id;
            $etudiants = $etudiants->filter(function ($e) use ($filiereId) {
                return $e->inscriptions
                    ->where('filiere_id', $filiereId)
                    ->isNotEmpty();
            });
        }

        $filieres = \App\Models\Filiere::whereIn('id', $filiereIds)->orderBy('nom')->get();

        return view('enseignants.etudiants', compact(
            'enseignant', 'etudiants', 'filieres', 'annee', 'matiereIds'
        ));
    }
}