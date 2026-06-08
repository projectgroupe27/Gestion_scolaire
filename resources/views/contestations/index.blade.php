@extends('layouts.app')

@section('title', 'Contestations')

@push('styles')
    <link href="{{ asset('assets/css/notes.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <div>
            <h1><i class="bi bi-flag me-2" style="color:#6366f1"></i>Contestations de notes</h1>
            <p>Gérez les contestations soumises par les étudiants</p>
        </div>
    </div>

    {{-- Alertes --}}
    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
    @endif
    @if(session('warning'))
        <div class="alert-warning-msg"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('warning') }}</div>
    @endif

    {{-- Compteurs --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:24px">
        <div style="background:#1e293b;border:1px solid rgba(234,179,8,0.3);border-radius:12px;padding:20px;text-align:center">
            <div style="font-size:2rem;font-weight:700;color:#eab308">{{ $enAttente->count() }}</div>
            <div style="color:#94a3b8;font-size:0.85rem">En attente</div>
        </div>
        <div style="background:#1e293b;border:1px solid rgba(99,102,241,0.3);border-radius:12px;padding:20px;text-align:center">
            <div style="font-size:2rem;font-weight:700;color:#6366f1">{{ $transmises->count() }}</div>
            <div style="color:#94a3b8;font-size:0.85rem">Transmises</div>
        </div>
        <div style="background:#1e293b;border:1px solid rgba(16,185,129,0.3);border-radius:12px;padding:20px;text-align:center">
            <div style="font-size:2rem;font-weight:700;color:#34d399">{{ $traitees->total() }}</div>
            <div style="color:#94a3b8;font-size:0.85rem">Traitées</div>
        </div>
    </div>

    {{-- ── EN ATTENTE ── --}}
    @if($enAttente->isNotEmpty())
    <div class="table-card" style="margin-bottom:24px">
        <div class="saisie-header">
            <span style="color:#eab308;font-weight:600">
                <i class="bi bi-hourglass-split me-1"></i> En attente ({{ $enAttente->count() }})
            </span>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Matière</th>
                        <th class="text-center">Session</th>
                        <th class="text-center">Note</th>
                        <th>Motif</th>
                        <th class="text-center">Soumise le</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enAttente as $c)
                    <tr>
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar">
                                    {{ strtoupper(substr($c->etudiant->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($c->etudiant->nom ?? '', 0, 1)) }}
                                </div>
                                <div class="student-name">{{ $c->etudiant->prenom }} {{ $c->etudiant->nom }}</div>
                            </div>
                        </td>
                        <td>
                            <div class="student-name">{{ $c->note->matiere->nom }}</div>
                            <small style="color:#64748b">{{ ucfirst($c->note->session) }} · {{ $c->note->annee_academique }}</small>
                        </td>
                        <td class="text-center">
                            <span class="badge-niveau">{{ ucfirst($c->note->session) }}</span>
                        </td>
                        <td class="text-center">
                            <span class="{{ $c->note->note >= 10 ? 'note-ok' : 'note-fail' }}">
                                {{ number_format($c->note->note, 2) }}/20
                            </span>
                        </td>
                        <td>
                            <span style="color:#94a3b8;font-size:0.85rem">
                                {{ Str::limit($c->motif, 80) }}
                            </span>
                            @if(strlen($c->motif) > 80)
                                <a href="#" onclick="afficherMotif('{{ addslashes($c->motif) }}')"
                                   style="color:#6366f1;font-size:0.78rem;display:block">Lire tout</a>
                            @endif
                        </td>
                        <td class="text-center" style="color:#64748b;font-size:0.85rem">
                            {{ $c->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="text-center">
                            <div style="display:flex;gap:8px;justify-content:center">
                                {{-- Transmettre à l'enseignant --}}
                                <form action="{{ route('contestations.transmettre', $c) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-action btn-voir"
                                        style="width:auto;padding:5px 10px;font-size:0.78rem"
                                        title="Transmettre à l'enseignant"
                                        onclick="return confirm('Transmettre cette contestation à l\'enseignant ?')">
                                        <i class="bi bi-send"></i> Transmettre
                                    </button>
                                </form>
                                {{-- Rejeter --}}
                                <button type="button" class="btn-action"
                                    style="width:auto;padding:5px 10px;font-size:0.78rem;
                                           background:rgba(239,68,68,0.1);color:#f87171;border-color:rgba(239,68,68,0.3)"
                                    onclick="ouvrirRejet({{ $c->id }})">
                                    <i class="bi bi-x-lg"></i> Rejeter
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ── TRANSMISES À L'ENSEIGNANT ── --}}
    @if($transmises->isNotEmpty())
    <div class="table-card" style="margin-bottom:24px">
        <div class="saisie-header">
            <span style="color:#6366f1;font-weight:600">
                <i class="bi bi-send me-1"></i> Transmises à l'enseignant ({{ $transmises->count() }})
            </span>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Matière</th>
                        <th class="text-center">Note actuelle</th>
                        <th class="text-center">Nouvelle note</th>
                        <th>Commentaire enseignant</th>
                        <th class="text-center">Transmise le</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transmises as $c)
                    <tr>
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar">
                                    {{ strtoupper(substr($c->etudiant->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($c->etudiant->nom ?? '', 0, 1)) }}
                                </div>
                                <div class="student-name">{{ $c->etudiant->prenom }} {{ $c->etudiant->nom }}</div>
                            </div>
                        </td>
                        <td>
                            <div class="student-name">{{ $c->note->matiere->nom }}</div>
                            <small style="color:#64748b">{{ ucfirst($c->note->session) }} · {{ $c->note->annee_academique }}</small>
                        </td>
                        <td class="text-center">
                            <span class="note-fail">{{ number_format($c->note->note, 2) }}/20</span>
                        </td>
                        <td class="text-center">
                            @if($c->nouvelle_note !== null)
                                <span class="{{ $c->nouvelle_note >= 10 ? 'note-ok' : 'note-fail' }}">
                                    {{ number_format($c->nouvelle_note, 2) }}/20
                                </span>
                            @else
                                <span style="color:#475569">En attente enseignant</span>
                            @endif
                        </td>
                        <td style="color:#94a3b8;font-size:0.85rem">
                            {{ $c->commentaire_enseignant ? Str::limit($c->commentaire_enseignant, 80) : '—' }}
                        </td>
                        <td class="text-center" style="color:#64748b;font-size:0.85rem">
                            {{ $c->transmis_le?->format('d/m/Y H:i') ?? '—' }}
                        </td>
                        <td class="text-center">
                            @if($c->nouvelle_note !== null)
                            <div style="display:flex;gap:8px;justify-content:center">
                                {{-- Accepter --}}
                                <form action="{{ route('contestations.accepter', $c) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-action btn-voir"
                                        style="width:auto;padding:5px 10px;font-size:0.78rem;
                                               background:rgba(16,185,129,0.1);color:#34d399;border-color:rgba(16,185,129,0.3)"
                                        onclick="return confirm('Accepter la nouvelle note {{ $c->nouvelle_note }}/20 ?')">
                                        <i class="bi bi-check-lg"></i> Accepter
                                    </button>
                                </form>
                                {{-- Rejeter --}}
                                <button type="button" class="btn-action"
                                    style="width:auto;padding:5px 10px;font-size:0.78rem;
                                           background:rgba(239,68,68,0.1);color:#f87171;border-color:rgba(239,68,68,0.3)"
                                    onclick="ouvrirRejet({{ $c->id }})">
                                    <i class="bi bi-x-lg"></i> Rejeter
                                </button>
                            </div>
                            @else
                                <span style="color:#475569;font-size:0.8rem">En attente de révision</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ── TRAITÉES ── --}}
    @if($traitees->isNotEmpty())
    <div class="table-card">
        <div class="saisie-header">
            <span style="color:#94a3b8;font-weight:600">
                <i class="bi bi-archive me-1"></i> Historique ({{ $traitees->total() }})
            </span>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Matière</th>
                        <th class="text-center">Note initiale</th>
                        <th class="text-center">Note finale</th>
                        <th class="text-center">Statut</th>
                        <th class="text-center">Traitée le</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($traitees as $c)
                    <tr>
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar">
                                    {{ strtoupper(substr($c->etudiant->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($c->etudiant->nom ?? '', 0, 1)) }}
                                </div>
                                <div class="student-name">{{ $c->etudiant->prenom }} {{ $c->etudiant->nom }}</div>
                            </div>
                        </td>
                        <td>
                            <div class="student-name">{{ $c->note->matiere->nom }}</div>
                            <small style="color:#64748b">{{ ucfirst($c->note->session) }} · {{ $c->note->annee_academique }}</small>
                        </td>
                        <td class="text-center">
                            <span class="note-fail">{{ number_format($c->note->note, 2) }}/20</span>
                        </td>
                        <td class="text-center">
                            @if($c->estAcceptee() && $c->nouvelle_note !== null)
                                <span class="{{ $c->nouvelle_note >= 10 ? 'note-ok' : 'note-fail' }}">
                                    {{ number_format($c->nouvelle_note, 2) }}/20
                                </span>
                            @else
                                <span style="color:#475569">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="{{ $c->couleurStatut() }}">{{ $c->libelleStatut() }}</span>
                            @if($c->estRejetee() && $c->commentaire_admin)
                                <div style="font-size:0.75rem;color:#64748b;margin-top:2px">
                                    {{ Str::limit($c->commentaire_admin, 50) }}
                                </div>
                            @endif
                        </td>
                        <td class="text-center" style="color:#64748b;font-size:0.85rem">
                            {{ $c->traite_le?->format('d/m/Y H:i') ?? '—' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="padding:16px">
            {{ $traitees->links() }}
        </div>
    </div>
    @endif

    @if($enAttente->isEmpty() && $transmises->isEmpty() && $traitees->isEmpty())
        <div class="empty-state">
            <i class="bi bi-flag"></i>
            <p>Aucune contestation pour le moment</p>
        </div>
    @endif

</div>

{{-- ── MODAL REJET ── --}}
<div id="modalRejet" style="
    display:none;position:fixed;inset:0;z-index:9999;
    background:rgba(0,0,0,0.6);align-items:center;justify-content:center">
    <div style="
        background:#1e293b;border:1px solid rgba(239,68,68,0.3);
        border-radius:16px;padding:32px;width:100%;max-width:480px">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <h3 style="color:#e2e8f0;margin:0">
                <i class="bi bi-x-circle me-2" style="color:#f87171"></i>Rejeter la contestation
            </h3>
            <button onclick="fermerRejet()" style="background:none;border:none;color:#64748b;font-size:1.3rem;cursor:pointer">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="formRejet" method="POST">
            @csrf
            <div style="margin-bottom:16px">
                <label style="color:#94a3b8;font-size:0.85rem;display:block;margin-bottom:8px">
                    Motif du rejet <span style="color:#f87171">*</span>
                </label>
                <textarea name="commentaire_admin" rows="4"
                    style="width:100%;background:#0f172a;border:1px solid rgba(239,68,68,0.3);
                           border-radius:8px;color:#e2e8f0;padding:12px;font-size:0.9rem;resize:vertical"
                    placeholder="Expliquez pourquoi vous rejetez cette contestation..."
                    required></textarea>
            </div>
            <div style="display:flex;gap:12px;justify-content:flex-end">
                <button type="button" onclick="fermerRejet()" class="btn-cancel">
                    <i class="bi bi-x-lg"></i> Annuler
                </button>
                <button type="submit" class="btn-submit"
                    style="background:rgba(239,68,68,0.15);color:#f87171;border:1px solid rgba(239,68,68,0.3)">
                    <i class="bi bi-x-circle"></i> Confirmer le rejet
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── MODAL MOTIF COMPLET ── --}}
<div id="modalMotif" style="
    display:none;position:fixed;inset:0;z-index:9999;
    background:rgba(0,0,0,0.6);align-items:center;justify-content:center">
    <div style="
        background:#1e293b;border:1px solid rgba(99,102,241,0.3);
        border-radius:16px;padding:32px;width:100%;max-width:480px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <h3 style="color:#e2e8f0;margin:0"><i class="bi bi-chat-text me-2"></i>Motif complet</h3>
            <button onclick="fermerMotif()" style="background:none;border:none;color:#64748b;font-size:1.3rem;cursor:pointer">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <p id="texteMotif" style="color:#94a3b8;line-height:1.7"></p>
        <div style="text-align:right;margin-top:16px">
            <button onclick="fermerMotif()" class="btn-cancel">Fermer</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function ouvrirRejet(id) {
    document.getElementById('formRejet').action = `/contestations/${id}/rejeter`;
    document.getElementById('modalRejet').style.display = 'flex';
}
function fermerRejet() {
    document.getElementById('modalRejet').style.display = 'none';
    document.querySelector('#formRejet textarea').value = '';
}

function afficherMotif(motif) {
    document.getElementById('texteMotif').textContent = motif;
    document.getElementById('modalMotif').style.display = 'flex';
}
function fermerMotif() {
    document.getElementById('modalMotif').style.display = 'none';
}

// Fermer modals en cliquant dehors
['modalRejet','modalMotif'].forEach(id => {
    document.getElementById(id).addEventListener('click', function(e) {
        if (e.target === this) this.style.display = 'none';
    });
});
</script>
@endpush