@extends('layouts.app')

@section('content')

    <div class="main">

        {{-- TOPBAR --}}
        <div class="topbar">
            {{-- Bouton hamburger (mobile uniquement) --}}
            <button class="hamburger" id="hamburgerBtn">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h4 class="welcome-text">
                    Bienvenue
                </h4>
            </div>
            <form method="GET" action="{{ route('users.index') }}" class="search-box">
                <i class="fa fa-search"></i>
                <input type="text" name="search" placeholder="Rechercher un utilisateur..."
                    value="{{ request('search') }}" onchange="this.form.submit()">
            </form>
        </div>

        {{-- ALERTES (viennent du controller) --}}
        @if (!empty($alertes))
            <div class="px-3 pt-3">
                @foreach ($alertes as $alerte)
                    <div class="alert alert-{{ $alerte['type'] }} alert-dismissible fade show" role="alert">
                        <i class="fa fa-exclamation-triangle me-2"></i>
                        {{ $alerte['message'] }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- CARDS --}}
        <div class="cards">

            <div class="card-box">
                <div class="icon bg1">
                    <i class="fa fa-user-graduate"></i>
                </div>
                <div class="stat-value">
                    <h3>{{ number_format($stats['total_etudiants']) }}</h3>
                </div>
                <p>Total Étudiants</p>
            </div>

            <div class="card-box">
                <div class="icon bg3">
                    <i class="bi bi-building-gear"></i>
                </div>
                <div class="stat-value">
                    <h3>{{ number_format($stats['total_personnels']) }}</h3>
                </div>
                <p>Personnels</p>
            </div>

            <div class="card-box">
                <div class="icon bg2">
                    <i class="fa fa-chalkboard-teacher"></i>
                </div>
                <div class="stat-value">
                    <h3>{{ number_format($stats['total_enseignants']) }}</h3>
                </div>
                <p>Enseignants</p>
            </div>

            <div class="card-box">
                <div class="icon bg4">
                    <i class="bi bi-building"></i>
                </div>
                <div class="stat-value">
                    <h3>{{ number_format($stats['total_entites']) }}</h3>
                </div>
                <p>Entités</p>
            </div>
            <div class="card-box">
                <div class="icon bg4">
                    <i class="bi bi-mortarboard"></i>
                </div>
                <div class="stat-value">
                    <h3>{{ number_format($stats['total_filieres']) }}</h3>
                </div>
                <p>Filières</p>
            </div>
            <div class="card-box">
                <div class="icon bg4">
                    <i class="bi bi-diagram-2"></i>
                </div>
                <div class="stat-value">
                    <h3>{{ number_format($stats['total_departements']) }}</h3>
                </div>
                <p>Départements</p>
            </div>

            <div class="card-box">
                <div class="icon bg1">
                    <i class="fa fa-clipboard-list"></i>
                </div>
                <div class="stat-value">
                    <h3>{{ number_format($stats['inscriptions_en_attente']) }}</h3>
                </div>
                <p>Inscription en attente</p>
            </div>

            <div class="card-box">
                <div class="icon bg2">
                    <i class="fa fa-chart-line"></i>
                </div>
                <div class="stat-value">
                    <h3>{{ $stats['taux_reussite'] }}%</h3>
                </div>
                <p>Taux de réussite</p>
            </div>

        </div>

        {{-- TABLEAU DES DERNIÈRES INSCRIPTIONS --}}
        @if ($dernieresInscriptions->isNotEmpty())
            <div class="p-3">
                <h5 class="mb-3">Dernières inscriptions</h5>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Étudiant</th>
                                <th>Filière</th>
                                <th>Année</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dernieresInscriptions as $inscription)
                                <tr>
                                    <td>
                                        {{ $inscription->etudiant?->prenom }}
                                        {{ $inscription->etudiant?->nom }}
                                    </td>
                                    <td>{{ optional($inscription->filiere)->nom ?? '—' }}</td>
                                    <td>{{ $inscription->annee_academique }}</td>
                                    <td>
                                        @php
                                            $statusClass = match ($inscription->statut) {
                                                'valide' => 'success',
                                                'rejete' => 'danger',
                                                default => 'warning',
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}">
                                            {{ $inscription->statut === 'valide' ? 'Validée' : ($inscription->statut === 'rejete' ? 'Rejetée' : 'En attente') }}
                                        </span>
                                    </td>
                                    <td>{{ $inscription->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>
@endsection
