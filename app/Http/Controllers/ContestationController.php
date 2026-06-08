<?php

namespace App\Http\Controllers;

use App\Models\Contestation;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContestationController extends Controller
{
    //  CÔTÉ ÉTUDIANT

    /**
     * Liste des notes de l'étudiant avec possibilité de contester
     */
    public function mesNotes(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        abort_unless($user->isEtudiant(), 403);

        $notes = Note::whereHas('etudiant', fn ($q) => $q->where('user_id', $user->id))
            ->with(['matiere.filiere', 'matiere.semestre', 'contestation'])
            ->orderByDesc('created_at')
            ->get();

        return view('contestations.mes-notes', compact('notes'));
    }

    /**
     * Soumettre une contestation
     */
    public function contester(Request $request, Note $note): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        abort_unless($user->isEtudiant(), 403);

        // Vérifier que la note appartient bien à cet étudiant
        abort_unless(
            $note->etudiant->user_id === $user->id,
            403,
            'Cette note ne vous appartient pas.'
        );
        abort_unless($user->isEtudiant(), 403);

        // Vérifier que les contestations sont activées
        if (!\App\Models\Parametre::contestationActive()) {
            return redirect()->back()
                ->with('error', 'Les contestations ne sont pas encore lancées.');
        }

        // Vérifier que la note appartient bien à cet étudiant

        // Vérifier délai de 7 jours
        if (!Contestation::dansDelai($note)) {
            return redirect()->back()
                ->with('error', 'Le délai de contestation de 7 jours est dépassé.');
        }

        // Vérifier qu'il n'y a pas déjà une contestation
        if (Contestation::dejaContestee($note->id)) {
            return redirect()->back()
                ->with('error', 'Vous avez déjà contesté cette note.');
        }

        $request->validate([
            'motif' => ['required', 'string', 'min:20', 'max:1000'],
        ], [
            'motif.required' => 'Le motif de contestation est obligatoire.',
            'motif.min'      => 'Le motif doit contenir au moins 20 caractères.',
            'motif.max'      => 'Le motif ne peut pas dépasser 1000 caractères.',
        ]);

        Contestation::create([
            'note_id'     => $note->id,
            'etudiant_id' => $note->etudiant_id,
            'motif'       => $request->input('motif'),
            'statut'      => 'en_attente',
        ]);

        return redirect()->back()
            ->with('success', 'Votre contestation a été soumise avec succès. L\'administration en sera informée.');
    }
    

    //  CÔTÉ ADMIN

    /**
     * Tableau de bord des contestations (admin)
     */
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        abort_unless($user->isAdmin() || $user->isPersonnel(), 403);

        $enAttente  = Contestation::enAttente()
            ->with(['note.matiere', 'note.etudiant', 'etudiant'])
            ->orderBy('created_at')
            ->get();

        $transmises = Contestation::transmises()
            ->with(['note.matiere', 'note.etudiant', 'etudiant'])
            ->orderBy('transmis_le')
            ->get();

        $traitees   = Contestation::traitees()
            ->with(['note.matiere', 'note.etudiant', 'etudiant', 'traitePar'])
            ->orderByDesc('traite_le')
            ->paginate(20);

        return view('contestations.index', compact('enAttente', 'transmises', 'traitees'));
    }

    /**
     * Transmettre une contestation à l'enseignant
     */
    public function transmettre(Contestation $contestation): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        abort_unless($user->isAdmin() || $user->isPersonnel(), 403);
        abort_unless($contestation->estEnAttente(), 403, 'Cette contestation ne peut plus être transmise.');

        $contestation->update([
            'statut'      => 'transmise',
            'transmis_le' => now(),
            'traite_par'  => $user->id,
        ]);

        return redirect()->back()
            ->with('success', 'Contestation transmise à l\'enseignant.');
    }

    /**
     * Rejeter une contestation (admin)
     */
    public function rejeter(Request $request, Contestation $contestation): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        abort_unless($user->isAdmin() || $user->isPersonnel(), 403);
        abort_unless(
            $contestation->estEnAttente() || $contestation->estTransmise(),
            403,
            'Cette contestation est déjà traitée.'
        );

        $request->validate([
            'commentaire_admin' => ['required', 'string', 'max:1000'],
        ], [
            'commentaire_admin.required' => 'Un commentaire est obligatoire pour rejeter une contestation.',
        ]);

        $contestation->update([
            'statut'             => 'rejetee',
            'commentaire_admin'  => $request->input('commentaire_admin'),
            'traite_par'         => $user->id,
            'traite_le'          => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Contestation rejetée.');
    }

    /**
     * Accepter la révision de l'enseignant et mettre à jour la note (admin)
     */
    public function accepter(Contestation $contestation): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        abort_unless($user->isAdmin() || $user->isPersonnel(), 403);
        abort_unless($contestation->estTransmise(), 403, 'La contestation doit être transmise et révisée par l\'enseignant.');
        abort_unless($contestation->nouvelle_note !== null, 403, 'L\'enseignant n\'a pas encore soumis de nouvelle note.');

        // Mettre à jour la note
        $contestation->note->update([
            'note' => $contestation->nouvelle_note,
        ]);

        $contestation->update([
            'statut'    => 'acceptee',
            'traite_par' => $user->id,
            'traite_le'  => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Contestation acceptée. La note a été mise à jour à ' . $contestation->nouvelle_note . '/20.');
    }

    //  CÔTÉ ENSEIGNANT

    /**
     * Liste des contestations transmises à l'enseignant
     */
    public function mesContestations(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        abort_unless($user->isEnseignant(), 403);

        // ← Récupérer l'id enseignant lié à ce user
        $enseignantId = $user->enseignant?->id;

        abort_unless($enseignantId, 403, 'Aucun profil enseignant trouvé.');

        $contestations = Contestation::whereIn('statut', ['transmise', 'rejetee','acceptee'])
            ->whereHas('note.matiere', fn($q) => $q->where('enseignant_id', $enseignantId))
            ->with(['note.matiere', 'note.etudiant', 'etudiant'])
            ->orderBy('transmis_le')
            ->get();

        return view('contestations.enseignant', compact('contestations'));
    }

    /**
     * L'enseignant soumet une nouvelle note après révision
     */
    public function reviser(Request $request, Contestation $contestation): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        abort_unless($user->isEnseignant(), 403);
        abort_unless($contestation->estTransmise(), 403, 'Cette contestation ne peut plus être révisée.');

        // ← Récupérer l'id enseignant lié à ce user
        $enseignantId = $user->enseignant?->id;

        abort_unless($enseignantId, 403, 'Aucun profil enseignant trouvé.');

        // ← Comparer avec enseignant_id, pas user->id
        abort_unless(
            $contestation->note->matiere->enseignant_id === $enseignantId,
            403,
            'Cette contestation ne vous concerne pas.'
        );

        $request->validate([
            'nouvelle_note'          => ['required', 'numeric', 'min:0', 'max:20'],
            'commentaire_enseignant' => ['required', 'string', 'max:1000'],
        ], [
            'nouvelle_note.required'          => 'La nouvelle note est obligatoire.',
            'nouvelle_note.numeric'           => 'La note doit être un nombre.',
            'commentaire_enseignant.required' => 'Un commentaire est obligatoire.',
        ]);

        $contestation->update([
            'nouvelle_note'          => $request->input('nouvelle_note'),
            'commentaire_enseignant' => $request->input('commentaire_enseignant'),
            'revise_le'              => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Révision soumise. L\'administration va examiner votre proposition.');
    }
}