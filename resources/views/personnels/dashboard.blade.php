@extends('layouts.app')

@section('title', 'Tableau de bord — Personnel')

@section('content')

@php
    /** @var \App\Models\User $user */
    $user      = auth()->user();
    $personnel = $user->personnel ?? null;
@endphp

<div class="main">

    {{-- TOPBAR --}}
    <div class="topbar">
        <button class="hamburger" id="hamburgerBtn">
            <i class="bi bi-list"></i>
        </button>
        <div>
            <h4 class="welcome-text">
                Bienvenue, <span>{{ $user->prenom . ' ' . $user->nom }}</span>
            </h4>
            <p style="font-size:0.8rem;margin:0;color:#64748b">
                Année académique {{ $annee }}
                @if($personnel?->service)
                    · <span style="color:#fbbf24">{{ $personnel->service }}</span>
                @endif
            </p>
        </div>
    </div>

    <div class="px-3 py-4">

        @if(session('success'))
            <div class="alert-success mb-3">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif

        {{-- ── CARDS STATS ── --}}
        <div class="cards">

            <div class="card-box">
                <div class="icon bg1"><i class="fa fa-calendar-day"></i></div>
                <div class="stat-value">
                    <h3>{{ number_format($stats['inscriptions_aujourd_hui']) }}</h3>
                </div>
                <p>Inscriptions aujourd'hui</p>
            </div>

            <div class="card-box">
                <div class="icon bg3"><i class="fa fa-hourglass-half"></i></div>
                <div class="stat-value">
                    <h3>{{ number_format($stats['inscriptions_en_attente']) }}</h3>
                </div>
                <p>Demandes en attente</p>
            </div>

            <div class="card-box">
                <div class="icon bg4"><i class="fa fa-file-lines"></i></div>
                <div class="stat-value">
                    <h3>{{ number_format($stats['total_inscriptions_annee']) }}</h3>
                </div>
                <p>Total inscriptions {{ $annee }}</p>
            </div>

            <div class="card-box">
                <div class="icon bg2"><i class="bi bi-briefcase-fill"></i></div>
                <div class="stat-value">
                    <h3 style="font-size:1rem">{{ $personnel?->poste ?? 'N/A' }}</h3>
                </div>
                <p>{{ $personnel?->service ?? 'Service' }}</p>
            </div>

        </div>

        {{-- ── INSCRIPTIONS EN ATTENTE ── --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:8px">

            {{-- Colonne gauche --}}
            <div class="table-card">
                <div style="padding:14px 20px;border-bottom:1px solid rgba(255,255,255,0.06);
                            display:flex;justify-content:space-between;align-items:center">
                    <h2 style="font-size:0.95rem;font-weight:600;color:#e2e8f0;margin:0">
                        <i class="fa fa-hourglass-half me-2" style="color:#fbbf24"></i>
                        Inscriptions en attente
                    </h2>
                    <a href="{{ route('inscriptions.index', ['statut' => 'en_attente']) }}"
                       style="font-size:0.75rem;color:#6366f1;text-decoration:none">
                        Voir tout →
                    </a>
                </div>

                @if($inscriptionsEnAttente->isNotEmpty())
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Étudiant</th>
                                <th>Filière</th>
                                <th class="text-center">Niveau</th>
                                <th class="text-center">Date</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inscriptionsEnAttente as $inscription)
                            <tr>
                                <td>
                                    <div class="student-cell">
                                        <div class="student-avatar" style="width:30px;height:30px;font-size:0.75rem">
                                            {{ strtoupper(substr($inscription->etudiant?->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($inscription->etudiant?->nom ?? '', 0, 1)) }}
                                        </div>
                                        <div class="student-name" style="font-size:0.85rem">
                                            {{ $inscription->etudiant?->prenom }}
                                            {{ $inscription->etudiant?->nom }}
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size:0.82rem;color:#94a3b8">
                                    {{ optional($inscription->filiere)->nom ?? '—' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge-niveau">{{ $inscription->niveau ?? '—' }}</span>
                                </td>
                                <td class="text-center" style="font-size:0.82rem;color:#64748b">
                                    {{ $inscription->created_at->format('d/m/Y') }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('inscriptions.show', $inscription) }}"
                                       class="btn-action btn-voir" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state" style="padding:30px">
                    <i class="bi bi-folder-check"></i>
                    <p>Aucune inscription en attente</p>
                </div>
                @endif
            </div>

            {{-- Colonne droite --}}
            <div class="table-card">
                <div style="padding:14px 20px;border-bottom:1px solid rgba(255,255,255,0.06)">
                    <h2 style="font-size:0.95rem;font-weight:600;color:#e2e8f0;margin:0">
                        <i class="fa fa-calendar-day me-2" style="color:#34d399"></i>
                        Inscriptions du jour
                    </h2>
                </div>

                @if($inscriptionsAujourdhui->isNotEmpty())
                <div style="padding:8px 0">
                    @foreach($inscriptionsAujourdhui as $inscription)
                    <div style="display:flex;align-items:center;justify-content:space-between;
                                padding:10px 20px;border-bottom:1px solid rgba(255,255,255,0.04)">
                        <div class="student-cell">
                            <div class="student-avatar" style="width:30px;height:30px;font-size:0.75rem">
                                {{ strtoupper(substr($inscription->etudiant?->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($inscription->etudiant?->nom ?? '', 0, 1)) }}
                            </div>
                            <div>
                                <div class="student-name" style="font-size:0.85rem">
                                    {{ $inscription->etudiant?->prenom }}
                                    {{ $inscription->etudiant?->nom }}
                                </div>
                                <div style="font-size:0.75rem;color:#64748b">
                                    {{ optional($inscription->filiere)->nom ?? '—' }}
                                    · {{ $inscription->niveau ?? '—' }}
                                </div>
                            </div>
                        </div>
                        <span style="background:rgba(52,211,153,0.1);color:#34d399;
                                     padding:2px 8px;border-radius:20px;font-size:0.75rem">
                            {{ $inscription->created_at->format('H:i') }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state" style="padding:30px">
                    <i class="bi bi-calendar-check"></i>
                    <p>Aucune inscription aujourd'hui</p>
                </div>
                @endif
            </div>

        </div>

    </div> {{-- fin .px-3.py-4 --}}

</div> {{-- fin .main --}}

@endsection