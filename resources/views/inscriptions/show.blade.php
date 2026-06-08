@extends('layouts.app')

@section('title', 'Détail inscription')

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
            <h1><i class="fa fa-clipboard-list me-2" style="color:#6366f1"></i>Détail de l'inscription</h1>
            <p>Informations complètes sur l'inscription</p>
        </div>

        {{-- Actions --}}
        <div class="d-flex gap-2 ms-auto flex-wrap">
            @can('update', $inscription)
            <a href="{{ route('inscriptions.edit', $inscription) }}"
               class="btn-action btn-edit" style="width:auto;padding:8px 16px;gap:6px;text-decoration:none">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            @endcan

            @if($inscription->statut === 'en_attente')
                @can('valider', $inscription)
                <form action="{{ route('inscriptions.valider', $inscription) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-action btn-valider"
                            style="width:auto;padding:8px 16px;gap:6px">
                        <i class="bi bi-check-lg"></i> Valider
                    </button>
                </form>
                <form action="{{ route('inscriptions.rejeter', $inscription) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-action btn-rejeter"
                            style="width:auto;padding:8px 16px;gap:6px"
                            onclick="return confirm('Rejeter cette inscription ?')">
                        <i class="bi bi-x-lg"></i> Rejeter
                    </button>
                </form>
                @endcan
            @endif

            @if($inscription->statut === 'valide')
                <a href="{{ route('inscriptions.attestation', $inscription) }}"
                   class="btn-action btn-valider" style="width:auto;padding:8px 16px;gap:6px;text-decoration:none">
                    <i class="bi bi-file-earmark-pdf"></i> Attestation d'inscription
                </a>
            @endif
        </div>
    </div>

    {{-- Alertes --}}
    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if(session('warning'))
        <div class="alert-warning-msg"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('warning') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
    @endif

    <div class="show-grid">

        {{-- Colonne gauche : Étudiant --}}
        <div class="show-card">
            <div class="show-card-header">
                <i class="fa fa-user-graduate"></i> Étudiant
            </div>
            <div class="show-card-body">

                <div class="student-avatar-lg">
                    {{ strtoupper(substr($inscription->etudiant?->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($inscription->etudiant?->nom ?? '', 0, 1)) }}
                </div>

                <div class="show-field-group">
                    <div class="show-field">
                        <span class="show-label">Nom complet</span>
                        <span class="show-value">
                            {{ $inscription->etudiant?->prenom }}
                            {{ $inscription->etudiant?->nom }}
                        </span>
                    </div>
                    <div class="show-field">
                        <span class="show-label">Matricule</span>
                        <span class="show-value">
                            @if($inscription->etudiant?->matricule)
                                <span class="badge-niveau">{{ $inscription->etudiant->matricule }}</span>
                            @else
                                <span style="color:#475569">Non attribué</span>
                            @endif
                        </span>
                    </div>
                    <div class="show-field">
                        <span class="show-label">Email</span>
                        <span class="show-value">
                            {{ $inscription->etudiant?->email ?? $inscription->etudiant?->user?->email ?? '—' }}
                        </span>
                    </div>
                    <div class="show-field">
                        <span class="show-label">Téléphone</span>
                        <span class="show-value">{{ $inscription->etudiant?->telephone ?? '—' }}</span>
                    </div>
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
                        <span class="show-label">Résidence actuelle</span>
                        <span class="show-value">{{ $inscription->etudiant?->residence_actuelle ?? '—' }}</span>
                    </div>
                    <div class="show-field">
                        <span class="show-label">Sexe</span>
                        <span class="show-value">
                            {{ $inscription->etudiant?->sexe === 'M' ? 'Masculin' : 'Féminin' }}
                        </span>
                    </div>

                    {{-- Acte de naissance --}}
                    <div class="show-field">
                        <span class="show-label">Acte de naissance</span>
                        <span class="show-value">
                            @if($inscription->etudiant?->acte_naissance)
                                <a href="{{ Storage::url($inscription->etudiant->acte_naissance) }}"
                                   target="_blank"
                                   class="btn-voir-detail" style="display:inline-flex;margin-top:4px">
                                    <i class="bi bi-file-earmark-text"></i> Voir le document
                                </a>
                            @else
                                <span style="color:#475569">Non soumis</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite --}}
        <div style="display:flex;flex-direction:column;gap:20px">

            {{-- Scolarité --}}
            <div class="show-card">
                <div class="show-card-header">
                    <i class="fa fa-book-open"></i> Scolarité
                </div>
                <div class="show-card-body">
                    <div class="show-field-group">
                        <div class="show-field">
                            <span class="show-label">Entité</span>
                            <span class="show-value">{{ optional($inscription->entite)->nom ?? '—' }}</span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Filière</span>
                            <span class="show-value">{{ optional($inscription->filiere)->nom ?? '—' }}</span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Niveau</span>
                            <span class="show-value">
                                @if($inscription->niveau)
                                    <span class="badge-niveau">{{ $inscription->niveau }}</span>
                                @else —
                                @endif
                            </span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Année académique</span>
                            <span class="show-value">{{ $inscription->annee_academique }}</span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Date d'inscription</span>
                            <span class="show-value">
                                {{ $inscription->date_inscription?->format('d/m/Y') ?? '—' }}
                            </span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Soumise le</span>
                            <span class="show-value">{{ $inscription->created_at->format('d/m/Y à H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statut --}}
            <div class="show-card">
                <div class="show-card-header">
                    <i class="bi bi-info-circle"></i> Statut
                </div>
                <div class="show-card-body">
                    @php
                        $map = [
                            'valide'     => ['label' => 'Validée',    'class' => 'status-valide',  'msg' => 'L\'inscription est validée. L\'étudiant est officiellement inscrit.',   'icon' => 'bi-check-circle-fill',  'msg-class' => 'success'],
                            'rejete'     => ['label' => 'Rejetée',    'class' => 'status-rejete',  'msg' => 'L\'inscription a été rejetée.',                                         'icon' => 'bi-x-circle-fill',      'msg-class' => 'danger'],
                            'en_attente' => ['label' => 'En attente', 'class' => 'status-attente', 'icon' => 'bi-clock-fill',         'msg-class' => 'warning'],
                        ];
                        $s = $map[$inscription->statut] ?? $map['en_attente'];
                    @endphp

                    <div class="show-field">
                        <span class="show-label">Statut actuel</span>
                        <span class="show-value">
                            <span class="{{ $s['class'] }}">
                                <i class="bi {{ $s['icon'] }} me-1"></i>{{ $s['label'] }}
                            </span>
                        </span>
                    </div>

                    {{-- Attestation --}}
                    @if($inscription->statut === 'valide')
                        <div class="show-field mt-3">
                            <span class="show-label">Attestation</span>
                            <span class="show-value">
                                @if($inscription->attestation_telechargee)
                                    <span style="color:#fbbf24">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Déjà téléchargée 
                                    </span>
                                @else
                                    <span style="color:#475569">
                                        <i class="bi bi-clock me-1"></i>
                                        Pas encore téléchargée
                                    </span>
                                @endif
                            </span>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

</div>
@endsection