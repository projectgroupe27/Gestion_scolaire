<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\Personnel;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DepartementController extends Controller
{
    public function index(): View
    {
        $departements = Departement::with('filieres')
            ->withCount('filieres')
            ->orderBy('nom')
            ->paginate(15);

        return view('departements.index', compact('departements'));
    }

    public function create(): View
    {
        $personnels = Personnel::orderBy('nom')->get();

        return view('departements.create', compact('personnels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom'          => 'required|string|max:200',
            'personnel_id' => 'nullable|exists:personnels,id',
        ]);

        Departement::create($validated);

        return redirect()->route('departements.index')
            ->with('success', 'Département créé avec succès.');
    }

    public function show(Departement $departement): View
    {
        $departement->load(['filieres.entite', 'filieres' => function ($q) {
            $q->withCount('matieres')->orderBy('nom');
        }]);

        return view('departements.show', compact('departement'));
    }

    public function edit(Departement $departement): View
    {
        $personnels = Personnel::orderBy('nom')->get();

        return view('departements.edit', compact('departement', 'personnels'));
    }

    public function update(Request $request, Departement $departement): RedirectResponse
    {
        $validated = $request->validate([
            'nom'          => 'required|string|max:200',
            'personnel_id' => 'nullable|exists:personnels,id',
        ]);

        $departement->update($validated);

        return redirect()->route('departements.index')
            ->with('success', 'Département mis à jour.');
    }

    public function destroy(Departement $departement): RedirectResponse
    {
        $departement->delete();

        return redirect()->route('departements.index')
            ->with('success', 'Département supprimé.');
    }
}