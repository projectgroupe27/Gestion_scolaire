@extends('layouts.app')

@section('title', 'Mes étudiants — ' . $enseignant->nom_complet)

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <a href="{{ route('enseignants.show', $enseignant) }}" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1><i class="fa fa-user-graduate me-2" style="color:#6366f1"></i>Mes étudiants</h1>
            <p>{{ $enseignant->nom_complet }} — {{ $etudiants->count() }} étudiant(s) — {{ $annee }}</p>
        </div>
    </div>

    {{-- Alertes --}}
    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif

    {{-- Filtres --}}
    <div class="filter-card" style="margin-bottom:20px">
        <form method="GET" action="{{ route('enseignants.etudiants', $enseignant) }}" class="filter-form">
            <div class="filter-grid">

                <div class="filter-group">
                    <label>Recherche</label>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" class="form-control"
                               placeholder="Nom, prénom, matricule..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="filter-group">
                    <label>Filière</label>
                    <select name="filiere_id" class="form-select">
                        <option value="">Toutes mes filières</option>
                        @foreach($filieres as $f)
                            <option value="{{ $f->id }}" {{ request('filiere_id') == $f->id ? 'selected' : '' }}>
                                {{ $f->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Année académique</label>
                    <input type="text" name="annee" class="form-control"
                           value="{{ $annee }}" placeholder="ex: 2025-2026">
                </div>

                <div class="filter-group" style="flex-direction:row;align-items:flex-end;gap:8px">
                    <button type="submit" class="btn-submit">
                        <i class="fa fa-filter"></i> Filtrer
                    </button>
                    <a href="{{ route('enseignants.etudiants', $enseignant) }}" class="btn-cancel">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Tableau --}}
    @if($etudiants->isEmpty())
        <div class="empty-state">
            <i class="fa fa-user-graduate"></i>
            <p>Aucun étudiant trouvé</p>
            <small>Vérifiez les inscriptions et les notes pour cette année</small>
        </div>
    @else
    <div class="table-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Matricule</th>
                        <th>Filière</th>
                        <th class="text-center">Statut inscription</th>
                        <th class="text-center">Notes saisies</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($etudiants as $etudiant)
                    @php
                        // Inscription active dans les filières de l'enseignant
                        $inscription = $etudiant->inscriptions->first();

                        // Notes dans les matières de l'enseignant
                        $notes       = $etudiant->notes ?? collect();
                        $nbNotes     = $notes->count();
                        $moyenne     = $nbNotes
                            ? round($notes->avg(fn($n) => $n->attributes['note'] ?? 0), 2)
                            : null;
                    @endphp
                    <tr>
                        {{-- Étudiant --}}
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar">
                                    {{ strtoupper(substr($etudiant->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($etudiant->nom ?? '', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="student-name">
                                        {{ $etudiant->prenom }} {{ $etudiant->nom }}
                                    </div>
                                    @if($etudiant->telephone)
                                        <div style="font-size:0.75rem;color:#64748b">
                                            <i class="bi bi-telephone me-1"></i>{{ $etudiant->telephone }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- Matricule --}}
                        <td>
                            <span class="badge-niveau">{{ $etudiant->matricule ?? '—' }}</span>
                        </td>

                        {{-- Filière --}}
                        <td style="font-size:0.85rem;color:#94a3b8">
                            {{ optional($inscription?->filiere)->nom ?? '—' }}
                            @if($inscription?->niveau)
                                <div style="font-size:0.75rem;color:#64748b">
                                    <span class="badge-niveau" style="font-size:0.7rem">
                                        {{ $inscription->niveau }}
                                    </span>
                                </div>
                            @endif
                        </td>

                        {{-- Statut inscription --}}
                        <td class="text-center">
                            @if($inscription)
                                @php
                                    $sc = match($inscription->statut) {
                                        'valide'     => 'status-valide',
                                        'en_attente' => 'status-attente',
                                        'rejete'     => 'status-rejete',
                                        default      => 'status-attente',
                                    };
                                    $sl = match($inscription->statut) {
                                        'valide'     => 'Validée',
                                        'en_attente' => 'En attente',
                                        'rejete'     => 'Rejetée',
                                        default      => '—',
                                    };
                                @endphp
                                <span class="{{ $sc }}">{{ $sl }}</span>
                            @else
                                <span class="status-attente">Non inscrit</span>
                            @endif
                        </td>

                        {{-- Notes saisies --}}
                        <td class="text-center">
                            @if($nbNotes > 0)
                                <span class="badge-niveau">{{ $nbNotes }}</span>
                            @else
                                <span style="color:#475569">—</span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('etudiants.show', $etudiant) }}"
                                   class="btn-action btn-voir" title="Voir le profil">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Footer --}}
        <div style="display:flex;justify-content:space-between;align-items:center;
                    padding:12px 20px;border-top:1px solid rgba(255,255,255,0.06)">
            <small style="color:#64748b">
                <strong style="color:#e2e8f0">{{ $etudiants->count() }}</strong> étudiant(s) au total
            </small>
        </div>

    </div>
    @endif

</div>
@endsection