<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use App\Models\Filiere;
use App\Models\Matiere;
use App\Models\Semestre;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MatiereController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
{
    $this->authorize('viewAny', Matiere::class);

    /** @var User $user */
    $user = Auth::user();

    // Construction de la requête 
    $query = Matiere::with(['filiere', 'enseignant', 'semestre'])
                    ->withCount('notes');

        //  Filtre par rôle 
        // Enseignant → uniquement ses matières
        if ($user->isEnseignant()) {
            $query->where('enseignant_id', $user->enseignant?->id);
        }

        // Filtre recherche (nom ou code) 
        if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('nom',  'LIKE', "%{$request->search}%")
              ->orWhere('code', 'LIKE', "%{$request->search}%");
        });
    }

    // Filtre par filière 
    if ($request->filled('filiere_id')) {
        $query->where('filiere_id', $request->filiere_id);
    }

    // Filtre par semestre 
    if ($request->filled('semestre_id')) {
        $query->where('semestre_id', $request->semestre_id);
    }

    // Résultats paginés 
    $matieres = $query->orderBy('code')->paginate(20)->withQueryString();

    // Données pour les filtres 
    $filieres  = Filiere::orderBy('nom')->get();
    $semestres = Semestre::orderBy('code')->get();

    // Filière sélectionnée (pour le fil d'Ariane) 
    $filiere = $request->filled('filiere_id')
        ? Filiere::find($request->filiere_id)
        : null;
    $toutesLesFilieres = Filiere::orderBy('nom')->get();
    return view('matieres.index', compact(
        'matieres',
        'filieres',
        'semestres',
        'filiere',
        'toutesLesFilieres',
    ));
}

    public function create()
    {
        $this->authorize('create', Matiere::class);
        $filieres = Filiere::orderBy('nom')->get();
        $enseignants = User::where('role', 'enseignant')->orderBy('name')->get();

        return view('matieres.create', compact('filieres', 'enseignants'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Matiere::class);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:matieres,code'],
            'nom' => ['required', 'string', 'max:255'],
            'filiere_id' => ['required', 'exists:filieres,id'],
            'enseignant_id' => ['nullable', 'exists:users,id'],
            'credit' => ['required', 'integer', 'min:1'],
        ]);

        Matiere::create($validated);

        return redirect()
            ->route('admin.matieres.index')
            ->with('success', 'Matière créée avec succès.');
    }

    public function show(Matiere $matiere)
    {
        $this->authorize('view', $matiere);
        $matiere->load(['filiere', 'enseignant', 'notes.etudiant']);

        return view('matieres.show', compact('matiere'));
    }

    public function edit(Matiere $matiere)
    {
        $this->authorize('update', $matiere);

        $filieres = Filiere::orderBy('nom')->get();
        $enseignants = User::where('role', 'enseignant')->orderBy('name')->get();

        return view('matieres.edit', compact('matiere', 'filieres', 'enseignants'));
    }

    public function update(Request $request, Matiere $matiere)
    {
        $this->authorize('update', $matiere);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:matieres,code,'.$matiere->id],
            'nom' => ['required', 'string', 'max:255'],
            'filiere_id' => ['required', 'exists:filieres,id'],
            'enseignant_id' => ['nullable', 'exists:users,id'],
            'credits' => ['required', 'integer', 'min:1'],
            
        ]);

        $matiere->update($validated);

        return redirect()
            ->route('matieres.show', $matiere)
            ->with('success', 'Matière mise à jour.');
    }

    public function destroy(Matiere $matiere)
    {
        $this->authorize('delete', $matiere);
        $matiere->delete();

        return redirect()
            ->route('matieres.index')
            ->with('success', 'Matière supprimée.');
    }

    // Affecter un enseignant à une matière.
    public function affecter(Request $request, Matiere $matiere)
    {
        $this->authorize('affecter', $matiere);
        $validated = $request->validate([
            'enseignant_id' => ['required', 'exists:users,id'],
        ]);

        $matiere->update(['enseignant_id' => $validated['enseignant_id']]);

        return redirect()
            ->route('matieres.show', $matiere)
            ->with('success', 'Enseignant affecté avec succès.');
    }
}