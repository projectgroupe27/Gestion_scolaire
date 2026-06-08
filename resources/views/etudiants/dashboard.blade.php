@extends('layouts.app')

@section('title', 'Tableau de bord — Étudiant')

@section('content')
    <div class="main">

        {{-- TOPBAR --}}
        <div class="topbar">
            <button class="hamburger" id="hamburgerBtn">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h4 class="welcome-text">
                    Bienvenue,
                    @if ($etudiant)
                        {{ optional($etudiant)->prenom }} {{ optional($etudiant)->nom }}
                    @else
                        <span>{{ Auth::user()->prenom ?? Auth::user()->name }}</span>
                    @endif
                </h4>
                @if ($inscription)
                    <p style="font-size:0.8rem;margin:0;color:#64748b">
                        {{ optional($inscription->filiere)->nom ?? '—' }}
                        · {{ $inscription->niveau ?? '—' }}
                        · {{ $annee }}
                    </p>
                @endif
            </div>

        </div>

        <div class="px-3 py-4">

            {{-- Alertes flash --}}
            @if (session('success'))
                <div class="alert-success mb-3"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
            @endif
            @if (session('info'))
                <div class="alert-info-msg mb-3"><i class="bi bi-info-circle-fill"></i> {{ session('info') }}</div>
            @endif

            {{-- ── Pas de profil étudiant ── --}}
            @if (!$etudiant)
                <div
                    style="background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);
                        border-radius:14px;padding:24px;text-align:center;max-width:600px;margin:0 auto">
                    <i class="bi bi-person-x" style="font-size:2.5rem;color:#fbbf24;display:block;margin-bottom:12px"></i>
                    <h5 style="color:#e2e8f0;margin-bottom:8px">Vous n'avez pas encore de profil étudiant</h5>
                    <p style="color:#94a3b8;font-size:0.88rem;margin-bottom:16px">
                        Soumettez une demande d'inscription pour accéder à toutes les fonctionnalités.
                    </p>
                    <a href="{{ route('inscriptions.create') }}" class="btn-submit" style="display:inline-flex">
                        <i class="bi bi-plus-lg"></i> Faire mon inscription
                    </a>
                </div>
            @else
                {{-- ── CARDS STATS ── --}}
                <div class="cards">

                    {{-- Statut inscription --}}
                    <div class="card-box">
                        <div
                            class="icon {{ $inscription?->statut === 'valide' ? 'bg2' : ($inscription?->statut === 'en_attente' ? 'bg3' : 'bg4') }}">
                            <i class="fa fa-clipboard-list"></i>
                        </div>
                        <div class="stat-value">
                            @if ($inscription)
                                <h3 style="font-size:1.1rem">
                                    {{ $inscription->statut === 'valide' ? 'Validée' : ($inscription->statut === 'en_attente' ? 'En attente' : 'Rejetée') }}
                                </h3>
                            @else
                                <h3 style="font-size:1rem;color:#475569">Aucune</h3>
                            @endif
                        </div>
                        <p>Inscription {{ $annee }}</p>
                    </div>

                    {{-- Matricule --}}
                    <div class="card-box">
                        <div class="icon bg1"><i class="bi bi-person-badge"></i></div>
                        <div class="stat-value">
                            <h3 style="font-size:1.1rem">{{ $etudiant->matricule ?? '—' }}</h3>
                        </div>
                        <p>Matricule</p>
                    </div>
                    {{-- Notes saisies --}}
                    <div class="card-box">
                        <div class="icon bg3"><i class="fa fa-pen"></i></div>
                        <div class="stat-value">
                            <h3>{{ $notesSaisies }}</h3>
                        </div>
                        <p>Notes disponibles</p>
                    </div>

                </div>

                {{-- ── STATUT INSCRIPTION DÉTAILLÉ ── --}}
                @if ($demandeEnAttente)
                    <div
                        style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.25);
                        border-radius:14px;padding:16px 20px;margin-bottom:24px;
                        display:flex;gap:14px;align-items:flex-start">
                        <i class="bi bi-hourglass-split" style="color:#fbbf24;font-size:1.2rem;margin-top:2px"></i>
                        <div>
                            <strong style="color:#fbbf24">Demande en attente</strong>
                            <p style="color:#94a3b8;font-size:0.85rem;margin:4px 0 0">
                                Votre demande d'inscription en
                                <strong style="color:#e2e8f0">{{ optional($demandeEnAttente->filiere)->nom }}</strong>
                                ({{ $demandeEnAttente->annee_academique }}) est en cours de traitement.
                            </p>
                        </div>
                    </div>
                @endif


            @endif {{-- fin @if ($etudiant) --}}

        </div>
    </div>
@endsection
