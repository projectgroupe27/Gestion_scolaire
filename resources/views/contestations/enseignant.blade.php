@extends('layouts.app')

@section('title', 'Mes Contestations')

@push('styles')
    <link href="{{ asset('assets/css/notes.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="page-wrapper">

        {{-- En-tête --}}
        <div class="page-header">
            <div>
                <h1><i class="bi bi-flag me-2" style="color:#6366f1"></i>Contestations à réviser</h1>
                <p>Examinez les contestations transmises par l'administration et proposez une révision</p>
            </div>
        </div>

        {{-- Alertes --}}
        @if (session('success'))
            <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
        @endif

        @if ($contestations->isEmpty())
            <div class="empty-state">
                <i class="bi bi-flag"></i>
                <p>Aucune contestation à traiter pour le moment</p>
            </div>
        @else
            <div class="table-card">
                <div class="saisie-header">
                    <span style="color:#6366f1;font-weight:600">
                        <i class="bi bi-hourglass-split me-1"></i>
                        {{ $contestations->count() }} contestation(s) à réviser
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Étudiant</th>
                                <th>Matière</th>
                                <th class="text-center">Session</th>
                                <th class="text-center">Note actuelle</th>
                                <th>Motif étudiant</th>
                                <th class="text-center">Transmise le</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($contestations as $c)
                                <tr>
                                    <td>
                                        <div class="student-cell">
                                            <div class="student-avatar">
                                                {{ strtoupper(substr($c->etudiant->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($c->etudiant->nom ?? '', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="student-name">{{ $c->etudiant->prenom }} {{ $c->etudiant->nom }}
                                                </div>
                                                <small style="color:#64748b">{{ $c->etudiant->matricule ?? '—' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="student-name">{{ $c->note->matiere->nom }}</div>
                                        <small style="color:#64748b">{{ $c->note->annee_academique }}</small>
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
                                        @if (strlen($c->motif) > 80)
                                            <a href="#" onclick="afficherMotif('{{ addslashes($c->motif) }}')"
                                                style="color:#6366f1;font-size:0.78rem;display:block">Lire tout</a>
                                        @endif
                                    </td>
                                    <td class="text-center" style="color:#64748b;font-size:0.85rem">
                                        {{ $c->transmis_le?->format('d/m/Y H:i') ?? '—' }}
                                    </td>
                                    <td class="text-center">
                                        @if ($c->estAcceptee())
                                            <div style="text-align:center">
                                                <span class="status-valide">
                                                    <i class="bi bi-check-lg"></i> Acceptée
                                                </span>
                                                <div style="font-size:0.75rem;color:#34d399;margin-top:4px">
                                                    Note finale : {{ number_format($c->nouvelle_note, 2) }}/20
                                                </div>
                                            </div>
                                        @elseif($c->estRejetee())
                                            <div style="text-align:center">
                                                <span class="status-rejete">
                                                    <i class="bi bi-x-lg"></i> Rejetée
                                                </span>
                                                @if ($c->commentaire_admin)
                                                    <div style="font-size:0.75rem;color:#f87171;margin-top:4px">
                                                        {{ $c->commentaire_admin }}
                                                    </div>
                                                @endif
                                            </div>
                                        @elseif($c->nouvelle_note !== null)
                                            <div style="text-align:center">
                                                <span class="status-attente">Révision soumise</span>
                                                <div style="font-size:0.78rem;color:#34d399;margin-top:4px">
                                                    {{ number_format($c->nouvelle_note, 2) }}/20
                                                </div>
                                                <small style="color:#64748b;font-size:0.75rem">En attente admin</small>
                                            </div>
                                        @else
                                            <button type="button" class="btn-action btn-voir"
                                                style="width:auto;padding:5px 12px;font-size:0.78rem"
                                                onclick="ouvrirRevision({{ $c->id }}, '{{ addslashes($c->note->matiere->nom) }}', {{ $c->note->note }})">
                                                <i class="bi bi-pencil"></i> Réviser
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

    {{-- ── MODAL RÉVISION ── --}}
    <div id="modalRevision"
        style="
    display:none;position:fixed;inset:0;z-index:9999;
    background:rgba(0,0,0,0.6);align-items:center;justify-content:center">
        <div
            style="
        background:#1e293b;border:1px solid rgba(99,102,241,0.3);
        border-radius:16px;padding:32px;width:100%;max-width:520px;
        box-shadow:0 25px 50px rgba(0,0,0,0.5)">

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
                <h3 style="color:#e2e8f0;margin:0">
                    <i class="bi bi-pencil me-2" style="color:#6366f1"></i>Réviser la note
                </h3>
                <button onclick="fermerRevision()"
                    style="background:none;border:none;color:#64748b;font-size:1.3rem;cursor:pointer">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div id="infoRevision"
                style="
            background:rgba(99,102,241,0.1);border:1px solid rgba(99,102,241,0.2);
            border-radius:8px;padding:12px;margin-bottom:20px;color:#94a3b8;font-size:0.88rem">
            </div>

            <form id="formRevision" method="POST">
                @csrf
                <div style="margin-bottom:16px">
                    <label style="color:#94a3b8;font-size:0.85rem;display:block;margin-bottom:8px">
                        Nouvelle note /20 <span style="color:#f87171">*</span>
                    </label>
                    <input type="number" name="nouvelle_note" id="inputNouvelleNote" min="0" max="20"
                        step="0.25" required
                        style="width:100%;background:#0f172a;border:1px solid rgba(99,102,241,0.3);
                           border-radius:8px;color:#e2e8f0;padding:12px;font-size:0.9rem"
                        placeholder="Ex: 12.50">
                </div>
                <div style="margin-bottom:20px">
                    <label style="color:#94a3b8;font-size:0.85rem;display:block;margin-bottom:8px">
                        Justification <span style="color:#f87171">*</span>
                    </label>
                    <textarea name="commentaire_enseignant" rows="4"
                        style="width:100%;background:#0f172a;border:1px solid rgba(99,102,241,0.3);
                           border-radius:8px;color:#e2e8f0;padding:12px;font-size:0.9rem;resize:vertical"
                        placeholder="Justifiez la révision de la note..." required></textarea>
                </div>

                <div
                    style="
                background:rgba(234,179,8,0.1);border:1px solid rgba(234,179,8,0.2);
                border-radius:8px;padding:10px;margin-bottom:16px;
                color:#fbbf24;font-size:0.82rem">
                    <i class="bi bi-info-circle me-1"></i>
                    Votre révision sera soumise à l'administration pour validation finale.
                </div>

                <div style="display:flex;gap:12px;justify-content:flex-end">
                    <button type="button" onclick="fermerRevision()" class="btn-cancel">
                        <i class="bi bi-x-lg"></i> Annuler
                    </button>
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-send"></i> Soumettre la révision
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ── MODAL MOTIF COMPLET ── --}}
    <div id="modalMotif"
        style="
    display:none;position:fixed;inset:0;z-index:9999;
    background:rgba(0,0,0,0.6);align-items:center;justify-content:center">
        <div
            style="
        background:#1e293b;border:1px solid rgba(99,102,241,0.3);
        border-radius:16px;padding:32px;width:100%;max-width:480px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                <h3 style="color:#e2e8f0;margin:0"><i class="bi bi-chat-text me-2"></i>Motif complet</h3>
                <button onclick="fermerMotif()"
                    style="background:none;border:none;color:#64748b;font-size:1.3rem;cursor:pointer">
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
        function ouvrirRevision(id, matiere, noteActuelle) {
            document.getElementById('infoRevision').innerHTML =
                `<i class="bi bi-book me-1"></i> <strong style="color:#e2e8f0">${matiere}</strong>
         &nbsp;·&nbsp; Note actuelle : <strong style="color:#f87171">${noteActuelle}/20</strong>`;

            document.getElementById('formRevision').action = `/mes-contestations/${id}/reviser`;
            document.getElementById('inputNouvelleNote').value = '';
            document.querySelector('#formRevision textarea').value = '';
            document.getElementById('modalRevision').style.display = 'flex';
        }

        function fermerRevision() {
            document.getElementById('modalRevision').style.display = 'none';
        }

        function afficherMotif(motif) {
            document.getElementById('texteMotif').textContent = motif;
            document.getElementById('modalMotif').style.display = 'flex';
        }

        function fermerMotif() {
            document.getElementById('modalMotif').style.display = 'none';
        }

        ['modalRevision', 'modalMotif'].forEach(id => {
            document.getElementById(id).addEventListener('click', function(e) {
                if (e.target === this) this.style.display = 'none';
            });
        });
    </script>
@endpush
