<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Entite;
use App\Models\Inscription;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use App\Mail\AttestationInscriptionMail;

class InscriptionController extends Controller
{
    use AuthorizesRequests;

    // ─────────────────────────────────────────────────────
    // UTILITAIRES
    // ─────────────────────────────────────────────────────

    private function anneeEnCours(): string
    {
        $annee = (int) now()->format('Y');
        $mois  = (int) now()->format('m');
        return $mois < 9 ? ($annee - 1).'-'.$annee : $annee.'-'.($annee + 1);
    }

    private function genererMatricule(): string
    {
        $annee = date('y');

        do {
            $numero    = rand(100, 9999);
            $matricule = 'ETU' . $numero . $annee;
            $existe    = Etudiant::where('matricule', $matricule)->exists();
        } while ($existe);

        return $matricule;
    }

    // ─────────────────────────────────────────────────────
    // INDEX
    // ─────────────────────────────────────────────────────

    public function index(Request $request): View|RedirectResponse
    {
        $query = Inscription::with(['etudiant.user', 'filiere'])->latest();

        // Étudiant → uniquement ses propres inscriptions
        if (Auth::user()->role === 'etudiant') {
            $etudiantId = Auth::user()->etudiant?->id;

            if (! $etudiantId) {
                $inscriptions = new LengthAwarePaginator([], 0, 15);
                return view('etudiants.inscriptions.index', compact('inscriptions'));
            }

            $query->where('etudiant_id', $etudiantId);
        }

        // Filtres
        if ($search = $request->get('search')) {
            $query->whereHas('etudiant', function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('matricule', 'like', "%{$search}%");
            });
        }

        if ($annee = $request->get('annee_academique')) {
            $query->where('annee_academique', $annee);
        }

        if ($filiereId = $request->get('filiere_id')) {
            $query->where('filiere_id', $filiereId);
        }

        if ($statut = $request->get('statut')) {
            $query->where('statut', $statut);
        }

        $sort         = $request->get('sort', 'id');
        $direction    = $request->get('direction', 'desc');
        $allowedSorts = ['id', 'nom', 'annee_academique', 'created_at'];

        if (in_array($sort, $allowedSorts)) {
            $sort === 'nom'
                ? $query->join('etudiants', 'inscriptions.etudiant_id', '=', 'etudiants.id')
                        ->orderBy('etudiants.nom', $direction)
                        ->select('inscriptions.*')
                : $query->orderBy($sort, $direction);
        }

        $inscriptions = $query->paginate(15)->withQueryString();
        $filieres     = Filiere::orderBy('nom')->get(['id', 'nom']);
        $annees       = Inscription::distinct()->orderByDesc('annee_academique')->pluck('annee_academique');

        $vue = Auth::user()->role === 'etudiant'
            ? 'etudiants.inscriptions.index'
            : 'inscriptions.index';

        return view($vue, compact('inscriptions', 'filieres', 'annees'));
    }

    // ─────────────────────────────────────────────────────
    // CREATE
    // ─────────────────────────────────────────────────────

    public function create(): View|RedirectResponse
    {
        $filieres = Filiere::orderBy('nom')->get();
        $entites  = Entite::orderBy('nom')->get();

        if (Auth::user()->role === 'etudiant') {
            $etudiant = Auth::user()->etudiant;
            $annee    = $this->anneeEnCours();

            // ── Vérifie inscription en attente ──
            $demandeEnAttente = $etudiant?->inscriptions()
                ->where('statut', 'en_attente')
                ->latest()
                ->first();

            if ($demandeEnAttente) {
                return redirect()->route('inscriptions.index')
                    ->with('info', 'Vous avez déjà une demande en attente pour '
                        . $demandeEnAttente->filiere?->nom
                        . ' (' . $demandeEnAttente->annee_academique . '). '
                        . 'Veuillez attendre la décision de l\'administration.');
            }

            // ── Vérifie inscription validée cette année ──
            $dejaInscrit = $etudiant?->inscriptions()
                ->where('annee_academique', $annee)
                ->where('statut', 'valide')
                ->exists();

            if ($dejaInscrit) {
                return redirect()->route('inscriptions.index')
                    ->with('info', 'Vous êtes déjà inscrit(e) pour l\'année ' . $annee . '.');
            }

            return view('etudiants.inscriptions.create', compact('filieres', 'entites'));
        }

        $this->authorize('create', Inscription::class);
        $etudiants = Etudiant::with('user')->orderBy('nom')->get();

        return view('inscriptions.create', compact('filieres','entites', 'etudiants'));
    }

    public function attestation(Inscription $inscription): Response|RedirectResponse
    {
        $this->authorize('view', $inscription);

        // Seules les inscriptions validées ont une attestation
        if ($inscription->statut !== 'valide') {
            return back()->with('error', 'L\'attestation n\'est disponible que pour les inscriptions validées.');
        }

        if ($inscription->attestation_telechargee) {
            return back()->with('error', 'Vous avez déjà téléchargé votre attestation. Elle vous a également été envoyée par mail.');
        }
        $inscription->load(['etudiant', 'filiere']);


        // ← Marquer comme téléchargée
        $inscription->update(['attestation_telechargee' => true]);
        $pdf = Pdf::loadView('inscriptions.attestation', compact('inscription'))
            ->setPaper('a4', 'portrait');

        $nom = strtoupper($inscription->etudiant->nom) . '_' . $inscription->etudiant->prenom;

        return $pdf->download("attestation_{$nom}.pdf");
    }

    // ─────────────────────────────────────────────────────
    // STORE
    // ─────────────────────────────────────────────────────

    public function store(Request $request): RedirectResponse
    {
        if (Auth::user()->role === 'etudiant') {
            return $this->storeEtudiant($request);
        }

        $this->authorize('create', Inscription::class);
        return $this->storeAdmin($request);
    }

    private function storeEtudiant(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nom'            => 'required|string|max:100',
            'prenom'         => 'required|string|max:100',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'nullable|string|max:100',
            'telephone'      => 'nullable|string|max:20',
            'residence_actuelle'  => 'nullable|string|max:150',
            'entite_id'         => 'nullable|exists:entites,id',
            'sexe'           => 'required|in:M,F',
            'acte_naissance' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'filiere_id'     => 'required|exists:filieres,id',
            'niveau'         => 'required|in:L1,L2,L3,M1,M2',
        ]);

        $user  = Auth::user();
        $etudiant = $user->etudiant;
        $annee = $this->anneeEnCours();

        $dejaEnAttente = Inscription::where('etudiant_id', $etudiant?->id)
            ->where('annee_academique', $annee)
            ->whereIn('statut', ['en_attente', 'valide'])
            ->exists();

        if ($dejaEnAttente) {
            return back()->with('error', 'Vous avez déjà une demande en cours pour cette année.');
        }

        DB::transaction(function () use ($data, $user, $annee, $request) {
            $etudiant = Etudiant::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nom'            => $data['nom'],
                    'prenom'         => $data['prenom'],
                    'date_naissance' => $data['date_naissance'],
                    'lieu_naissance' => $data['lieu_naissance'] ?? null,
                    'telephone'      => $data['telephone'] ?? null,
                    'residence_actuelle' => $data['residence_actuelle'] ?? null,
                    'entite_id' => $data['entite_id'] ?? null,
                    'email'          => $user->email,
                    'sexe'           => $data['sexe'],
                    'acte_naissance' => $request->file('acte_naissance')->store('actes_naissance', 'public'),
                ]
            );

            Inscription::create([
                'etudiant_id'      => $etudiant->id,
                'user_id'          => $user->id,
                'entite_id'        => $data['entite_id'] ?? null,
                'filiere_id'       => $data['filiere_id'],
                'niveau'           => $data['niveau'],
                'annee_academique' => $annee,
                'statut'           => 'en_attente',
                'date_inscription' => now()->toDateString(),
            ]);
        });

        return redirect()->route('etudiants.dashboard')
            ->with('success', 'Demande soumise avec succès. En attente de validation.');
    }

    private function storeAdmin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'etudiant_id'      => 'required|exists:etudiants,id',
            'filiere_id'       => 'required|exists:filieres,id',
            'niveau'           => 'required|string',
            'entite_id'           => 'nullable|exists:entites,id',
            'annee_academique' => 'required|string',
            'statut'           => 'required|in:en_attente,valide,rejete',
        ]);

        $validated['date_inscription'] = now()->toDateString();

        Inscription::create($validated);

        return redirect()->route('inscriptions.index')
            ->with('success', 'Inscription créée avec succès.');
    }

    // ─────────────────────────────────────────────────────
    // SHOW / EDIT / UPDATE / DESTROY
    // ─────────────────────────────────────────────────────

    public function show(Inscription $inscription): View
    {
        $this->authorize('view', $inscription);
        $inscription->load(['etudiant.user', 'filiere']);

        return view('inscriptions.show', compact('inscription'));
    }

    public function edit(Inscription $inscription): View
    {
        $this->authorize('update', $inscription);
        $filieres  = Filiere::orderBy('nom')->get();
        $etudiants = Etudiant::with('user')->orderBy('nom')->get();

        return view('inscriptions.edit', compact('inscription', 'filieres', 'etudiants'));
    }

    public function update(Request $request, Inscription $inscription): RedirectResponse
    {
        $this->authorize('update', $inscription);

        $validated = $request->validate([
            'filiere_id'       => 'required|exists:filieres,id',
            'annee_academique' => 'required|string',
            'entite_id'           => 'nullable|exists:entites,id',
            'niveau'           => 'required|string|max:50',
            'statut'           => 'required|in:en_attente,valide,rejete',
        ]);

        $inscription->update($validated);

        return redirect()->route('inscriptions.index')
            ->with('success', 'Inscription mise à jour.');
    }

    public function destroy(Inscription $inscription): RedirectResponse
    {
        $this->authorize('delete', $inscription);
        $inscription->delete();

        return redirect()->route('inscriptions.index')
            ->with('success', 'Inscription supprimée.');
    }

    // ─────────────────────────────────────────────────────
    // VALIDER / REJETER
    // ─────────────────────────────────────────────────────


    public function valider(Inscription $inscription): RedirectResponse
    {
        $this->authorize('valider', $inscription);

        DB::transaction(function () use ($inscription) {
            $inscription->update(['statut' => 'valide']);

            $etudiant = $inscription->etudiant;
            if (! $etudiant->matricule) {
                $etudiant->update(['matricule' => $this->genererMatricule()]);
            }
        });

        // Recharger pour avoir le matricule à jour
        $inscription->refresh()->load('etudiant', 'filiere');

        // Envoyer l'attestation par mail
        $email = $inscription->etudiant->email
            ?? $inscription->etudiant->user?->email;

        if ($email) {
            try {
                Mail::to($email)->send(new AttestationInscriptionMail($inscription));
                $msgMail = "Attestation envoyée à {$email}.";
            } catch (\Exception $e) {
                $msgMail = "Mail non envoyé (erreur SMTP).";
            }
        } else {
            $msgMail = "Aucun email trouvé pour cet étudiant.";
        }

        return back()->with('success', "Inscription validée. Matricule : {$inscription->etudiant->matricule}. {$msgMail}");
    }

    public function rejeter(Inscription $inscription): RedirectResponse
    {
        $this->authorize('rejeter', $inscription);
        $inscription->update(['statut' => 'rejete']);

        return back()->with('warning', 'Inscription rejetée.');
    }
}