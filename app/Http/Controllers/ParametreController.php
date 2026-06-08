<?php

namespace App\Http\Controllers;

use App\Models\Parametre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ParametreController extends Controller
{
    // ══════════════════════════════════════════
    //  ADMIN — Configuration globale
    // ══════════════════════════════════════════

    public function admin(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless($user->isAdmin() || $user->isPersonnel(), 403);

        $general      = Parametre::groupe('general');
        $academique   = Parametre::groupe('academique');
        $contestation = Parametre::groupe('contestation');

        return view('parametres.admin', compact('general', 'academique', 'contestation'));
    }

    public function updateAdmin(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless($user->isAdmin() || $user->isPersonnel(), 403);

        $section = $request->input('section', 'releve');

        return match ($section) {
            'releve'       => $this->updateSectionReleve($request),
            'academique'   => $this->updateSectionAcademique($request),
            'contestation' => $this->updateSectionContestation($request),
            default        => redirect()->back()->with('error', 'Section inconnue.'),
        };
    }

    // ── Section : Relevé de notes ──
    private function updateSectionReleve(Request $request): RedirectResponse
    {
        $request->validate([
            'nom_court_etablissement' => ['nullable', 'string', 'max:100'],
            'ville_etablissement'     => ['nullable', 'string', 'max:100'],
            'titre_signataire'        => ['nullable', 'string', 'max:255'],
            'signataire_releve'       => ['nullable', 'string', 'max:255'],
            'sous_titre_gauche'       => ['nullable', 'string', 'max:255'],
            'sous_titre_droit'        => ['nullable', 'string', 'max:255'],
            'logo_gauche'             => ['nullable', 'image', 'max:2048'],
            'logo_droit'              => ['nullable', 'image', 'max:2048'],
        ]);

        foreach (['logo_gauche', 'logo_droit'] as $logoKey) {
            if ($request->hasFile($logoKey)) {
                $ancien = Parametre::get($logoKey);
                if ($ancien && Storage::disk('public')->exists($ancien)) {
                    Storage::disk('public')->delete($ancien);
                }
                $path = $request->file($logoKey)->store('logos', 'public');
                Parametre::set($logoKey, $path, 'general');
            }
        }

        foreach (['nom_court_etablissement', 'ville_etablissement', 'titre_signataire',
                  'signataire_releve', 'sous_titre_gauche', 'sous_titre_droit'] as $cle) {
            Parametre::set($cle, $request->input($cle), 'general');
        }

        return redirect()->back()->with('success', 'Paramètres du relevé mis à jour.');
    }

    // ── Section : Paramètres académiques ──
    private function updateSectionAcademique(Request $request): RedirectResponse
    {
        $request->validate([
            'annee_academique' => ['required', 'string', 'regex:/^\d{4}-\d{4}$/'],
            'session_active'   => ['required', 'in:normale,rattrapage'],
        ], [
            'annee_academique.regex' => 'Format invalide. Exemple : 2025-2026',
        ]);

        Parametre::set('annee_academique', $request->input('annee_academique'), 'academique');
        Parametre::set('session_active',   $request->input('session_active'),   'academique');

        return redirect()->back()->with('success', 'Paramètres académiques mis à jour.');
    }

    // ── Section : Contestation ──
    private function updateSectionContestation(Request $request): RedirectResponse
    {
        $request->validate([
            'delai_contestation'  => ['required', 'integer', 'min:1', 'max:30'],
            'contestation_active' => ['nullable'],
        ]);

        Parametre::set('delai_contestation',  $request->input('delai_contestation'),             'contestation');
        Parametre::set('contestation_active', $request->has('contestation_active') ? '1' : '0', 'contestation');

        return redirect()->back()->with('success', 'Paramètres des contestations mis à jour.');
    }

    // ══════════════════════════════════════════
    //  PROFIL — Commun à tous les rôles
    // ══════════════════════════════════════════

    public function profil(): View
    {
        /** @var \App\Models\User $user */
        $user = \App\Models\User::with(['etudiant', 'enseignant', 'personnel'])
            ->findOrFail(Auth::id());

        return view('parametres.profil', compact('user'));
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $role = $user->role;

        $rules = [
            'nom'       => ['required', 'string', 'max:100'],
            'prenom'    => ['required', 'string', 'max:100'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'photo'     => ['nullable', 'image', 'max:2048'],
        ];

        if ($role === 'etudiant') {
            $rules['date_naissance']     = ['nullable', 'date'];
            $rules['lieu_naissance']     = ['nullable', 'string', 'max:100'];
            $rules['nationalite']        = ['nullable', 'string', 'max:100'];
            $rules['residence_actuelle'] = ['nullable', 'string', 'max:255'];
        }

        $request->validate($rules);

        match ($role) {
            'etudiant'   => $this->updateEtudiant($request, $user),
            'enseignant' => $this->updateEnseignant($request, $user),
            'personnel'  => $this->updatePersonnel($request, $user),
            'admin'      => $this->updateUserBase($request, $user),
            default      => null,
        };

        return redirect()->back()->with('success', 'Profil mis à jour avec succès.');
    }

    // ══════════════════════════════════════════
    //  MOT DE PASSE
    // ══════════════════════════════════════════

    public function updateMotDePasse(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'current_password'      => ['required', 'string'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required', 'string'],
        ], [
            'current_password.required' => 'Le mot de passe actuel est obligatoire.',
            'password.min'              => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed'        => 'La confirmation ne correspond pas.',
        ]);

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.'])
                ->withInput();
        }

        $user->update(['password' => Hash::make($request->input('password'))]);

        return redirect()->back()->with('success', 'Mot de passe mis à jour avec succès.');
    }

    // ══════════════════════════════════════════
    //  HELPERS PRIVÉS
    // ══════════════════════════════════════════

    private function updateEtudiant(Request $request, $user): void
    {
        $etudiant = $user->etudiant;
        if (!$etudiant) return;

        $data = [
            'nom'                => $request->input('nom'),
            'prenom'             => $request->input('prenom'),
            'telephone'          => $request->input('telephone'),
            'date_naissance'     => $request->input('date_naissance'),
            'lieu_naissance'     => $request->input('lieu_naissance'),
            'nationalite'        => $request->input('nationalite'),
            'residence_actuelle' => $request->input('residence_actuelle'),
        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->sauvegarderPhoto($request, $etudiant->photo, 'photos');
        }

        $etudiant->update($data);
    }

    private function updateEnseignant(Request $request, $user): void
    {
        $enseignant = $user->enseignant;
        if (!$enseignant) return;

        $data = [
            'nom'       => $request->input('nom'),
            'prenom'    => $request->input('prenom'),
            'telephone' => $request->input('telephone'),
        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->sauvegarderPhoto($request, $enseignant->photo, 'photos');
        }

        $enseignant->update($data);
    }

    private function updatePersonnel(Request $request, $user): void
    {
        $personnel = $user->personnel;
        if (!$personnel) return;

        $data = [
            'nom'       => $request->input('nom'),
            'prenom'    => $request->input('prenom'),
            'telephone' => $request->input('telephone'),
        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->sauvegarderPhoto($request, $personnel->photo, 'photos');
        }

        $personnel->update($data);
    }

    private function updateUserBase(Request $request, $user): void
    {
        $user->update([
            'nom'    => $request->input('nom'),
            'prenom' => $request->input('prenom'),
        ]);
    }

    private function sauvegarderPhoto(Request $request, ?string $ancienne, string $dossier): string
    {
        if ($ancienne && Storage::disk('public')->exists($dossier . '/' . $ancienne)) {
            Storage::disk('public')->delete($dossier . '/' . $ancienne);
        }

        $fichier = $request->file('photo');
        $nom     = time() . '_' . $fichier->getClientOriginalName();
        $fichier->storeAs($dossier, $nom, 'public');

        return $nom;
    }
}