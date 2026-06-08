@extends('layouts.app')

@section('title', 'Mes inscriptions')

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="page-wrapper">

        {{-- En-tête --}}
        <div class="page-header">
            <a href="{{ route('etudiants.dashboard') }}" class="back-btn">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1><i class="fa fa-clipboard-list me-2" style="color:#6366f1"></i>Mes inscriptions</h1>
                <p>Historique de toutes vos demandes d'inscription</p>
            </div>
            <a href="{{ route('inscriptions.create') }}" class="btn-submit ms-auto">
                <i class="bi bi-plus-lg"></i> Nouvelle demande
            </a>
        </div>

        {{-- Alertes --}}
        @if (session('success'))
            <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if (session('info'))
            <div class="alert-info-msg"><i class="bi bi-info-circle-fill"></i> {{ session('info') }}</div>
        @endif

        {{-- Contenu --}}
        @if ($inscriptions->isEmpty())
            <div class="empty-state">
                <i class="fa fa-clipboard-list"></i>
                <p>Aucune inscription pour le moment</p>
                <small>Soumettez votre première demande d'inscription</small>
                <a href="{{ route('inscriptions.create') }}" class="btn-submit mt-3">
                    <i class="bi bi-plus-lg"></i> Faire une demande
                </a>
            </div>
        @else
            {{-- Cartes timeline --}}
            <div class="timeline">
                @foreach ($inscriptions as $inscription)
                    @php
                        $map = [
                            'valide' => [
                                'label' => 'Validée',
                                'class' => 'status-valide',
                                'icon' => 'bi-check-circle-fill',
                                'color' => '#34d399',
                            ],
                            'rejete' => [
                                'label' => 'Rejetée',
                                'class' => 'status-rejete',
                                'icon' => 'bi-x-circle-fill',
                                'color' => '#f87171',
                            ],
                            'en_attente' => [
                                'label' => 'En attente',
                                'class' => 'status-attente',
                                'icon' => 'bi-clock-fill',
                                'color' => '#fbbf24',
                            ],
                        ];
                        $s = $map[$inscription->statut] ?? $map['en_attente'];
                    @endphp

                    <div class="timeline-item">
                        <div class="timeline-dot"
                            style="background: {{ $s['color'] }}; box-shadow: 0 0 0 4px {{ $s['color'] }}22">
                            <i class="bi {{ $s['icon'] }}" style="color: {{ $s['color'] }}; font-size:1.1rem"></i>
                        </div>

                        <div class="timeline-card">
                            <div class="timeline-header">
                                <div>
                                    <h3 class="timeline-filiere">{{ optional($inscription->filiere)->nom ?? '—' }}</h3>
                                    <span class="timeline-annee">{{ $inscription->annee_academique }}</span>
                                    @if ($inscription->niveau)
                                        <span class="badge-niveau ms-2">{{ $inscription->niveau }}</span>
                                    @endif
                                </div>
                                <span class="{{ $s['class'] }}">{{ $s['label'] }}</span>
                            </div>

                            <div class="timeline-meta">
                                <span><i class="bi bi-calendar3 me-1"></i> Soumise le
                                    {{ $inscription->created_at->format('d/m/Y') }}</span>
                                @if ($inscription->date_inscription)
                                    <span><i class="bi bi-pen me-1"></i> Date inscription :
                                        {{ $inscription->date_inscription->format('d/m/Y') }}</span>
                                @endif
                                @if ($inscription->etudiant?->matricule && $inscription->statut === 'valide')
                                    <span><i class="bi bi-person-badge me-1"></i> Matricule : <strong
                                            style="color:#e2e8f0">{{ $inscription->etudiant->matricule }}</strong></span>
                                @endif
                            </div>

                            {{-- Message selon statut --}}
                            @if ($inscription->statut === 'en_attente')
                                <div class="status-message status-message-warning">
                                    <i class="bi bi-hourglass-split"></i>
                                    Votre demande est en cours de traitement par l'administration.
                                </div>
                            @elseif($inscription->statut === 'valide')
                                <div class="status-message status-message-success">
                                    <i class="bi bi-check-circle"></i>
                                    Inscription confirmée. Vous êtes officiellement inscrit(e) pour cette année.
                                </div>
                            @elseif($inscription->statut === 'rejete')
                                <div class="status-message status-message-danger">
                                    <i class="bi bi-x-circle"></i>
                                    Demande rejetée. Contactez l'administration pour plus d'informations.
                                </div>
                            @endif

                            <div class="timeline-footer">
                                <a href="{{ route('inscriptions.show', $inscription) }}" class="btn-voir-detail">
                                    <i class="bi bi-eye me-1"></i> Voir le détail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="pagination-wrapper">
                {{ $inscriptions->withQueryString()->links() }}
            </div>

        @endif

    </div>
@endsection
