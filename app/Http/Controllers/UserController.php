<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use App\Models\Personnel;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    use AuthorizesRequests;

    // LISTE

    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $query = User::whereIn('role', ['enseignant', 'etudiant', 'personnel']);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name',  'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filtre rôle
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filtre statut
        if ($request->filled('statut')) {
            $request->statut === 'suspendu'
                ? $query->whereNotNull('suspended_at')
                : $query->whereNull('suspended_at');
        }

        $users = $query->latest()
            ->with(['etudiant', 'enseignant', 'personnel'])
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    // SHOW

    public function show(User $user): View
    {
        $this->authorize('view', $user);

        $user->load(['etudiant', 'enseignant', 'personnel']);

        return view('users.show', compact('user'));
    }

    // CREATE / STORE

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'prenom'   => ['required', 'string', 'max:255'],
            'nom'      => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role'     => ['required', 'in:admin,personnel,enseignant'],
            'sexe'     => ['required', 'in:M,F'],
            'telephone'=> ['nullable', 'string', 'max:20'],
            // Enseignant
            'grade_enseignant' => ['required_if:role,enseignant', 'nullable', 'in:Assistant,Docteur,Professeur'],
            // Personnel
            'poste'            => ['required_if:role,personnel', 'nullable', 'string', 'max:100'],
            'service'          => ['required_if:role,personnel', 'nullable', 'string', 'max:100'],

        ]);

        try {
            DB::transaction(function () use ($validated) {
                $prenom = ucfirst(strtolower($validated['prenom']));
                $nom    = strtoupper($validated['nom']);

                // 1. Créer le compte user
                $user = User::create([
                    'name'     => $prenom . ' ' . $nom,
                    'email'    => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role'     => $validated['role'], //  rôle dynamique
                ]);

                // 2. Créer le profil selon le rôle
                if ($validated['role'] === 'enseignant') {
                    $user->enseignant()->create([
                        'nom'      => $nom,
                        'prenom'   => $prenom,
                        'email'    => $validated['email'],
                        'sexe'     => $validated['sexe'],
                        'telephone'=> $validated['telephone'] ?? null,
                        'grade_enseignant' => $validated['grade_enseignant'],
                    ]);
                }

                if ($validated['role'] === 'personnel') {
                    $user->personnel()->create([
                        'nom'      => $nom,
                        'prenom'   => $prenom,
                        'email'    => $validated['email'],
                        'sexe'     => $validated['sexe'],
                        'telephone' => $validated['telephone'] ?? null,
                        'poste'     => $validated['poste'],
                        'service'   => $validated['service'],

                    ]);
                }
            });

            return redirect()->route('users.index')
                ->with('success', 'Utilisateur créé avec succès.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    // EDIT / UPDATE

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        $user->load(['enseignant', 'personnel']);

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $validated = $request->validate([
            'prenom'    => ['required', 'string', 'max:255'],
            'nom'       => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'unique:users,email,' . $user->id],
            'telephone' => ['nullable', 'string', 'max:20'],
            'sexe'      => ['required', 'in:M,F'],
        ]);

        try {
            DB::transaction(function () use ($validated, $user) {
                $prenom = ucfirst(strtolower($validated['prenom']));
                $nom    = strtoupper($validated['nom']);

                $user->update([
                    'name'  => $prenom . ' ' . $nom,
                    'email' => $validated['email'],
                ]);

                // Mettre à jour le profil associé
                $profil = $user->enseignant ?? $user->personnel;
                $profil?->update([
                    'nom'       => $nom,
                    'prenom'    => $prenom,
                    'email'     => $validated['email'],
                    'sexe'      => $validated['sexe'],
                    'telephone' => $validated['telephone'] ?? null,
                ]);
            });

            return redirect()->route('users.show', $user)
                ->with('success', 'Utilisateur mis à jour avec succès.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    // DESTROY

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur supprimé.');
    }

    // ═══════════════════════════════════════════════════════
    // SUSPENDRE / RÉACTIVER
    // ═══════════════════════════════════════════════════════

    public function suspendre(User $user): RedirectResponse
    {
        $this->authorize('suspendre', $user);

        $user->update([
            'suspended_at' => $user->suspended_at ? null : now(),
        ]);

        $message = $user->suspended_at ? 'Compte suspendu.' : 'Compte réactivé.';

        return back()->with('success', $message);
    }
}