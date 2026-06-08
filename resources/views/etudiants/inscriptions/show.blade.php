@extends('layouts.app')

@section('title', 'Détail de mon inscription')

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="page-wrapper">

        {{-- En-tête --}}
        <div class="page-header">
            <a href="{{ route('inscriptions.index') }}" class="back-btn">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1><i class="fa fa-clipboard-list me-2" style="color:#6366f1"></i>Mon inscription</h1>
                <p>{{ optional($inscription->filiere)->nom }} — {{ $inscription->annee_academique }}</p>
            </div>

            @if ($inscription->statut === 'valide')
                @if (!$inscription->attestation_telechargee)
                    <a href="{{ route('inscriptions.attestation', $inscription) }}" class="btn-voir-detail"
                        style="color:#34d399;border-color:rgba(16,185,129,0.3)">
                        <i class="bi bi-file-earmark-pdf"></i> Télécharger l'attestation
                    </a>
                @else
                    <div class="status-message status-message-warning mt-2" style="border-radius:8px">
                        <i class="bi bi-info-circle"></i>
                        Attestation déjà téléchargée. Consultez votre email pour la retrouver.
                    </div>
                @endif
            @endif
        </div>

        {{-- Statut en bannière --}}
        @php
            $map = [
                'valide' => [
                    'label' => 'Validée',
                    'class' => 'status-message-success',
                    'icon' => 'bi-check-circle-fill',
                    'color' => '#34d399',
                ],
                'rejete' => [
                    'label' => 'Rejetée',
                    'class' => 'status-message-danger',
                    'icon' => 'bi-x-circle-fill',
                    'color' => '#f87171',
                ],
                'en_attente' => [
                    'label' => 'En attente',
                    'class' => 'status-message-warning',
                    'icon' => 'bi-clock-fill',
                    'color' => '#fbbf24',
                ],
            ];
            $s = $map[$inscription->statut] ?? $map['en_attente'];
        @endphp

        <div class="status-message {{ $s['class'] }}" style="border-radius:12px;margin-bottom:24px;max-width:780px">
            <i class="bi {{ $s['icon'] }}" style="font-size:1.1rem"></i>
            <div>
                <strong>Statut : {{ $s['label'] }}</strong><br>
                @if ($inscription->statut === 'en_attente')
                    Votre demande est en cours de traitement. Vous serez notifié(e) dès qu'une décision sera prise.
                @elseif($inscription->statut === 'valide')
                    Votre inscription est confirmée. Vous pouvez télécharger votre attestation.
                @elseif($inscription->statut === 'rejete')
                    Votre demande a été rejetée. Contactez l'administration pour plus d'informations.
                @endif
            </div>
        </div>

        <div class="show-grid">

            {{-- Informations personnelles --}}
            <div class="show-card">
                <div class="show-card-header">
                    <i class="fa fa-user"></i> Informations personnelles
                </div>
                <div class="show-card-body">
                    <div class="student-avatar-lg">
                        {{ strtoupper(substr($inscription->etudiant?->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($inscription->etudiant?->nom ?? '', 0, 1)) }}
                    </div>
                    <div class="show-field-group">
                        <div class="show-field">
                            <span class="show-label">Nom complet</span>
                            <span class="show-value">{{ $inscription->etudiant?->prenom }}
                                {{ $inscription->etudiant?->nom }}</span>
                        </div>
                        @if ($inscription->etudiant?->matricule)
                            <div class="show-field">
                                <span class="show-label">Matricule</span>
                                <span class="show-value"><span
                                        class="badge-niveau">{{ $inscription->etudiant->matricule }}</span></span>
                            </div>
                        @endif
                        <div class="show-field">
                            <span class="show-label">Date de naissance</span>
                            <span class="show-value">
                                {{ $inscription->etudiant?->date_naissance
                                    ? \Carbon\Carbon::parse($inscription->etudiant->date_naissance)->format('d/m/Y')
                                    : '—' }}
                            </span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Lieu de naissance</span>
                            <span class="show-value">{{ $inscription->etudiant?->lieu_naissance ?? '—' }}</span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Téléphone</span>
                            <span class="show-value">{{ $inscription->etudiant?->telephone ?? '—' }}</span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Résidence actuelle</span>
                            <span class="show-value">{{ $inscription->etudiant?->residence_actuelle ?? '—' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Scolarité --}}
            <div class="show-card">
                <div class="show-card-header">
                    <i class="fa fa-book-open"></i> Scolarité
                </div>
                <div class="show-card-body">
                    <div class="show-field-group">
                        <div class="show-field">
                            <span class="show-label">Entité</span>
                            <span class="show-value">
                                @if ($inscription->entite)
                                    <span class="badge-niveau">{{ $inscription->entite }}</span>
                                @else
                                    —
                                @endif
                            </span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Filière</span>
                            <span class="show-value">{{ optional($inscription->filiere)->nom ?? '—' }}</span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Niveau</span>
                            <span class="show-value">
                                @if ($inscription->niveau)
                                    <span class="badge-niveau">{{ $inscription->niveau }}</span>
                                @else
                                    —
                                @endif
                            </span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Année académique</span>
                            <span class="show-value">{{ $inscription->annee_academique }}</span>
                        </div>
                        @if ($inscription->entite)
                            <div class="show-field">
                                <span class="show-label">Entité</span>
                                <span class="show-value">{{ $inscription->entite }}</span>
                            </div>
                        @endif
                        <div class="show-field">
                            <span class="show-label">Date d'inscription</span>
                            <span class="show-value">{{ $inscription->date_inscription?->format('d/m/Y') ?? '—' }}</span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Soumise le</span>
                            <span class="show-value">{{ $inscription->created_at->format('d/m/Y à H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
