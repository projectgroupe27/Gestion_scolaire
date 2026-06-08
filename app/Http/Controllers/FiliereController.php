<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\Entite;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FiliereController extends Controller
{
    public function index(): View
    {
        $filieres = Filiere::with(['entite', 'departement','matieres'])
            ->withCount('matieres')
            ->orderBy('nom')
            ->paginate(15);

        return view('filieres.index', compact('filieres'));
    }

    public function create(): View
    {
        $entites      = Entite::orderBy('nom')->get();
        $departements = Departement::orderBy('nom')->get();

        return view('filieres.create', compact('entites', 'departements'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom'            => 'required|string|max:200',
            'code'           => 'nullable|string|max:20',
            'niveau'         => 'required|in:Licence,Master,Doctorat',
            'duree_annees'   => 'required|integer|min:1|max:8',
            'nbre_credits'   => 'required|integer|min:1',
            'entite_id'      => 'nullable|exists:entites,id',
            'departement_id' => 'nullable|exists:departements,id',
        ]);

        Filiere::create($validated);

        return redirect()->route('filieres.index')
            ->with('success', 'Filière créée avec succès.');
    }

    public function show(Filiere $filiere): View
    {
        $filiere->load(['entite', 'departement']);

        $matieres = \App\Models\Matiere::where('filiere_id', $filiere->id)
            ->with('semestre', 'enseignant')
            ->orderBy('semestre_id')
            ->orderBy('nom')
            ->get()
            ->groupBy(function ($m) {
                return $m->semestre ? $m->semestre->nom : 'Sans semestre';
            });

        return view('filieres.show', compact('filiere', 'matieres'));
    }

    public function edit(Filiere $filiere): View
    {
        $entites      = Entite::orderBy('nom')->get();
        $departements = Departement::orderBy('nom')->get();

        return view('filieres.edit', compact('filiere', 'entites', 'departements'));
    }

    public function update(Request $request, Filiere $filiere): RedirectResponse
    {
        $validated = $request->validate([
            'nom'            => 'required|string|max:200',
            'code'           => 'nullable|string|max:20',
            'niveau'         => 'required|in:Licence,Master,Doctorat',
            'duree_annees'   => 'required|integer|min:1|max:8',
            'nbre_credits'   => 'required|integer|min:1',
            'entite_id'      => 'nullable|exists:entites,id',
            'departement_id' => 'nullable|exists:departements,id',
        ]);

        $filiere->update($validated);

        return redirect()->route('filieres.index')
            ->with('success', 'Filière mise à jour.');
    }

    public function destroy(Filiere $filiere): RedirectResponse
    {
        $filiere->delete();

        return redirect()->route('filieres.index')
            ->with('success', 'Filière supprimée.');
    }
}