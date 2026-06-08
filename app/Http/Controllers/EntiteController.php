<?php

namespace App\Http\Controllers;

use App\Models\Entite;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EntiteController extends Controller
{
    public function index(): View
    {
        $entites = Entite::withCount(['filieres'])
            ->orderBy('nom')
            ->paginate(15);

        return view('entites.index', compact('entites'));
    }

    public function create(): View
    {
        return view('entites.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom'         => 'required|string|max:200',
            'sigle'       => 'nullable|string|max:20',
            'code'        => 'nullable|string|max:50',
            'description' => 'nullable|string|max:500',
        ]);

        Entite::create($validated);

        return redirect()->route('entites.index')
            ->with('success', 'Entité créée avec succès.');
    }

    public function show(Entite $entite): View
    {
        $entite->load(['filieres.departement', 'filieres' => function ($q) {
            $q->withCount('matieres')->orderBy('nom');
        }]);

        return view('entites.show', compact('entite'));
    }

    public function edit(Entite $entite): View
    {
        return view('entites.edit', compact('entite'));
    }

    public function update(Request $request, Entite $entite): RedirectResponse
    {
        $validated = $request->validate([
            'nom'         => 'required|string|max:200',
            'sigle'       => 'nullable|string|max:20',
            'code'        => 'nullable|string|max:50',
            'description' => 'nullable|string|max:500',
        ]);

        $entite->update($validated);

        return redirect()->route('entites.index')
            ->with('success', 'Entité mise à jour.');
    }

    public function destroy(Entite $entite): RedirectResponse
    {
        $entite->delete();

        return redirect()->route('entites.index')
            ->with('success', 'Entité supprimée.');
    }
}