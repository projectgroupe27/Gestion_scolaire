@extends('layouts.app')
@section('title', 'Détail note')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="page-wrapper">

        <div class="page-header">
            <a href="{{ route('notes.index') }}" class="back-btn"><i class="bi bi-arrow-left"></i></a>
            <div>
                <h1><i class="fa fa-pen me-2" style="color:#6366f1"></i>Détail de la note</h1>
                <p>{{ $note->matiere?->nom }} — {{ $note->annee_academique }}</p>
            </div>
            @if (!$note->validee)
                <div class="d-flex gap-2 ms-auto">
                    <a href="{{ route('notes.edit', $note) }}" class="btn-action btn-edit"
                        style="width:auto;padding:8px 16px;gap:6px;text-decoration:none">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                </div>
            @endif
        </div>

        @if (session('success'))
            <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif

        @php
            $noteVal = $note?->note;
        @endphp
        <div class="show-grid">

            {{-- Infos note --}}
            <div class="show-card">
                <div class="show-card-header"><i class="fa fa-pen"></i> Note</div>
                <div class="show-card-body">

                    {{-- Note en grand --}}
                    <div
                        style="text-align:center;padding:20px 0;border-bottom:1px solid rgba(255,255,255,0.05);margin-bottom:16px">
                        @if ($noteVal !== null)
                            <div style="font-size:3rem;font-weight:800;color:{{ $noteVal >= 10 ? '#34d399' : '#f87171' }}">
                                {{ number_format($noteVal, 2) }}
                            </div>
                            <div style="font-size:0.85rem;color:#64748b">/ 20</div>
                            <div style="margin-top:8px;font-style:italic;color:#94a3b8">{{ $note->appreciation }}</div>
                        @else
                            <div style="font-size:2rem;color:#475569">—</div>
                            <div style="color:#64748b;font-size:0.85rem">Non noté</div>
                        @endif
                    </div>

                    <div class="show-field-group">
                        <div class="show-field">
                            <span class="show-label">Session</span>
                            <span class="show-value"><span class="badge-niveau">{{ ucfirst($note->session) }}</span></span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Année académique</span>
                            <span class="show-value">{{ $note->annee_academique }}</span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Statut</span>
                            <span class="show-value">
                                @if ($note->validee)
                                    <span class="status-valide"><i class="bi bi-lock-fill me-1"></i>Validée</span>
                                @else
                                    <span class="status-attente">Non validée — modifiable</span>
                                @endif
                            </span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Résultat</span>
                            <span class="show-value">
                                @if ($noteVal !== null)
                                    @if ($noteVal >= 10)
                                        <span class="status-valide"><i class="bi bi-check-lg me-1"></i>Validé</span>
                                    @else
                                        <span class="status-rejete"><i class="bi bi-x-lg me-1"></i></span>
                                    @endif
                                @else
                                    —
                                @endif
                            </span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Saisie par</span>
                            <span class="show-value">{{ optional($note->saisiPar)->prenom . ' ' . optional($note->saisiPar)->nom ?? '—' }}</span>
                        </div>
                        @if ($note->contestee)
                            <div class="show-field">
                                <span class="show-label">Contestation</span>
                                <span class="show-value" style="color:#fbbf24">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    {{ $note->motif_contest ?? '—' }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Infos étudiant & matière --}}
            <div style="display:flex;flex-direction:column;gap:20px">

                <div class="show-card">
                    <div class="show-card-header"><i class="fa fa-user-graduate"></i> Étudiant</div>
                    <div class="show-card-body">
                        <div class="show-field-group">
                            <div class="show-field">
                                <span class="show-label">Nom complet</span>
                                <span class="show-value">{{ $note->etudiant?->prenom }} {{ $note->etudiant?->nom }}</span>
                            </div>
                            <div class="show-field">
                                <span class="show-label">Matricule</span>
                                <span class="show-value">
                                    <span class="badge-niveau">{{ $note->etudiant?->matricule ?? '—' }}</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="show-card">
                    <div class="show-card-header"><i class="fa fa-book"></i> Matière</div>
                    <div class="show-card-body">
                        <div class="show-field-group">
                            <div class="show-field">
                                <span class="show-label">Nom</span>
                                <span class="show-value">{{ $note->matiere?->nom ?? '—' }}</span>
                            </div>
                            <div class="show-field">
                                <span class="show-label">Code</span>
                                <span class="show-value">{{ $note->matiere?->code ?? '—' }}</span>
                            </div>
                            <div class="show-field">
                                <span class="show-label">Crédits</span>
                                <span class="show-value">{{ $note->matiere?->credit ?? '—' }}</span>
                            </div>
                            <div class="show-field">
                                <span class="show-label">Semestre</span>
                                <span class="show-value">{{ $note->semestre?->nom ?? '—' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection
