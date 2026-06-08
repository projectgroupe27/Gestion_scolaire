@extends('layouts.app')

@section('title', 'Mes Notes')

@push('styles')
    <link href="{{ asset('assets/css/notes.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <div>
            <h1><i class="fa fa-graduation-cap me-2" style="color:#6366f1"></i>Mes Notes</h1>
            <p>Consultez vos notes et contestez si nécessaire (délai : 7 jours après la saisie)</p>
        </div>
    </div>

    {{-- Alertes --}}
    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
    @endif

    @if($notes->isEmpty())
        <div class="empty-state">
            <i class="fa fa-graduation-cap"></i>
            <p>Aucune note disponible pour le moment</p>
        </div>
    @else
        <div class="table-card">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Matière</th>
                            <th>Filière</th>
                            <th class="text-center">Session</th>
                            <th class="text-center">Année</th>
                            <th class="text-center">Note /20</th>
                            <th class="text-center">Statut</th>
                            <th class="text-center">Contestation</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notes as $note)
                        @php
                            $jours         = now()->diffInDays($note->created_at);
                            $dansDelai     = $jours <= 7;
                            $dejaContestee = $note->contestation !== null;
                            $peutContester = $dansDelai && !$dejaContestee;
                        @endphp
                        <tr>
                            <td>
                                <div class="student-name">{{ $note->matiere->nom }}</div>
                                @if($note->matiere->semestre)
                                    <small style="color:#64748b">{{ $note->matiere->semestre->nom }}</small>
                                @endif
                            </td>
                            <td style="color:#94a3b8">{{ $note->matiere->filiere->nom ?? '—' }}</td>
                            <td class="text-center">
                                <span class="badge-niveau">{{ ucfirst($note->session) }}</span>
                            </td>
                            <td class="text-center" style="color:#94a3b8">{{ $note->annee_academique }}</td>
                            <td class="text-center">
                                @if($note->note !== null)
                                    <span class="{{ $note->note >= 10 ? 'note-ok' : 'note-fail' }}">
                                        {{ number_format($note->note, 2) }}
                                    </span>
                                @else
                                    <span style="color:#475569">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($note->note !== null)
                                    @if($note->note >= 10)
                                        <span class="status-valide"><i class="bi bi-check-lg"></i> Validé</span>
                                    @else
                                        <span class="status-rejete"><i class="bi bi-x-lg"></i> Non validé</span>
                                    @endif
                                @else
                                    <span class="status-attente">En attente</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($dejaContestee)
                                    @php $c = $note->contestation @endphp
                                    <span class="{{ $c->couleurStatut() }}">
                                        {{ $c->libelleStatut() }}
                                    </span>
                                    @if($c->estRejetee() && $c->commentaire_admin)
                                        <div style="font-size:0.75rem;color:#f87171;margin-top:4px">
                                            {{ $c->commentaire_admin }}
                                        </div>
                                    @endif
                                    @if($c->estAcceptee())
                                        <div style="font-size:0.75rem;color:#34d399;margin-top:4px">
                                            Nouvelle note : {{ number_format($c->nouvelle_note, 2) }}/20
                                        </div>
                                    @endif
                                @else
                                    <span style="color:#475569">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($note->note === null)
                                    <span style="color:#475569;font-size:0.8rem">Note non saisie</span>
                                @elseif($dejaContestee)
                                    <span style="color:#475569;font-size:0.8rem">Déjà contestée</span>
                                @elseif(!$dansDelai)
                                    <span style="color:#475569;font-size:0.8rem">Délai expiré</span>
                                @elseif(!\App\Models\Parametre::contestationActive())
                                    <span style="color:#475569;font-size:0.8rem">Contestations désactivées</span>
                                @else
                                    {{-- Bouton qui ouvre le modal --}}
                                    <button type="button"
                                            class="btn-action btn-voir"
                                            style="width:auto;padding:5px 12px;font-size:0.78rem"
                                            onclick="ouvrirModal({{ $note->id }}, '{{ addslashes($note->matiere->nom) }}', {{ $note->note }})">
                                        <i class="bi bi-flag"></i> Contester
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

{{-- ── MODAL CONTESTATION ── --}}
<div id="modalContestation" style="
    display:none;position:fixed;inset:0;z-index:9999;
    background:rgba(0,0,0,0.6);align-items:center;justify-content:center">
    <div style="
        background:#1e293b;border:1px solid rgba(99,102,241,0.3);
        border-radius:16px;padding:32px;width:100%;max-width:520px;
        box-shadow:0 25px 50px rgba(0,0,0,0.5)">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <h3 style="color:#e2e8f0;margin:0">
                <i class="bi bi-flag me-2" style="color:#6366f1"></i>Contester une note
            </h3>
            <button onclick="fermerModal()" style="background:none;border:none;color:#64748b;font-size:1.3rem;cursor:pointer">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div id="infoNote" style="
            background:rgba(99,102,241,0.1);border:1px solid rgba(99,102,241,0.2);
            border-radius:8px;padding:12px;margin-bottom:20px;color:#94a3b8;font-size:0.88rem">
        </div>

        <form id="formContestation" method="POST">
            @csrf
            <div style="margin-bottom:16px">
                <label style="color:#94a3b8;font-size:0.85rem;display:block;margin-bottom:8px">
                    Motif de contestation <span style="color:#f87171">*</span>
                </label>
                <textarea name="motif" rows="5"
                    style="width:100%;background:#0f172a;border:1px solid rgba(99,102,241,0.3);
                           border-radius:8px;color:#e2e8f0;padding:12px;font-size:0.9rem;resize:vertical"
                    placeholder="Expliquez pourquoi vous contestez cette note (minimum 20 caractères)..."
                    minlength="20" maxlength="1000" required></textarea>
                <small style="color:#475569">Minimum 20 caractères, maximum 1000</small>
            </div>

            <div style="display:flex;gap:12px;justify-content:flex-end">
                <button type="button" onclick="fermerModal()" class="btn-cancel">
                    <i class="bi bi-x-lg"></i> Annuler
                </button>
                <button type="submit" class="btn-submit">
                    <i class="bi bi-flag"></i> Soumettre la contestation
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function ouvrirModal(noteId, matiere, note) {
    document.getElementById('infoNote').innerHTML =
        `<i class="bi bi-book me-1"></i> <strong style="color:#e2e8f0">${matiere}</strong>
         &nbsp;·&nbsp; Note : <strong style="color:#f87171">${note}/20</strong>`;

    document.getElementById('formContestation').action = `/mes-notes/contester/${noteId}`;
    document.getElementById('modalContestation').style.display = 'flex';
}

function fermerModal() {
    document.getElementById('modalContestation').style.display = 'none';
    document.querySelector('#formContestation textarea').value = '';
}

// Fermer en cliquant dehors
document.getElementById('modalContestation').addEventListener('click', function(e) {
    if (e.target === this) fermerModal();
});
</script>
@endpush