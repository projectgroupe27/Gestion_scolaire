@extends('layouts.app')

@section('title', 'Inscriptions')

@push('styles')
    <link href="{{ asset('assets/css/inscription.css')}}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <div>
            <h1><i class="fa fa-clipboard-list me-2" style="color:#6366f1"></i>Inscriptions</h1>
            <p>Gestion de toutes les inscriptions — {{ $annees->first() ?? '' }}</p>
        </div>
        @can('create', App\Models\Inscription::class)
        <a href="{{ route('inscriptions.create') }}" class="btn-submit ms-auto">
            <i class="bi bi-plus-lg"></i> Nouvelle inscription
        </a>
        @endcan
    </div>

    {{-- Alertes --}}
    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if(session('warning'))
        <div class="alert-warning-msg"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('warning') }}</div>
    @endif

    {{-- Filtres --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('inscriptions.index') }}" class="filter-form">
            <div class="filter-grid">

                <div class="filter-group">
                    <label>Recherche</label>
                    <div class="input-icon">
                        <i class="fa fa-search"></i>
                        <input type="text" name="search" class="form-control"
                               placeholder="Nom, prénom, matricule..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="filter-group">
                    <label>Filière</label>
                    <select name="filiere_id" class="form-select">
                        <option value="">Toutes les filières</option>
                        @foreach($filieres as $filiere)
                            <option value="{{ $filiere->id }}"
                                {{ request('filiere_id') == $filiere->id ? 'selected' : '' }}>
                                {{ $filiere->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Année académique</label>
                    <select name="annee_academique" class="form-select">
                        <option value="">Toutes les années</option>
                        @foreach($annees as $annee)
                            <option value="{{ $annee }}"
                                {{ request('annee_academique') === $annee ? 'selected' : '' }}>
                                {{ $annee }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Statut</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente" {{ request('statut') === 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="valide"     {{ request('statut') === 'valide'     ? 'selected' : '' }}>Validée</option>
                        <option value="rejete"     {{ request('statut') === 'rejete'     ? 'selected' : '' }}>Rejetée</option>
                    </select>
                </div>

            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-submit">
                    <i class="fa fa-filter"></i> Filtrer
                </button>
                <a href="{{ route('inscriptions.index') }}" class="btn-cancel">
                    <i class="bi bi-x-lg"></i> Réinitialiser
                </a>
            </div>
        </form>
    </div>

    {{-- Compteur --}}
    <div class="result-count">
        <span>{{ $inscriptions->total() }} inscription(s) trouvée(s)</span>
    </div>

    {{-- Tableau --}}
    @if($inscriptions->isEmpty())
        <div class="empty-state">
            <i class="fa fa-clipboard-list"></i>
            <p>Aucune inscription trouvée</p>
            <small>Modifiez vos filtres ou créez une nouvelle inscription</small>
        </div>
    @else
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'nom', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}"
                               class="sort-link">
                                Étudiant
                                @if(request('sort') === 'nom')
                                    <i class="bi bi-arrow-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th>Filière</th>
                        <th>Niveau</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'annee_academique', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}"
                               class="sort-link">
                                Année
                                @if(request('sort') === 'annee_academique')
                                    <i class="bi bi-arrow-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th>Statut</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}"
                               class="sort-link">
                                Date
                                @if(request('sort') === 'created_at')
                                    <i class="bi bi-arrow-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inscriptions as $inscription)
                    <tr>
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar">
                                    {{ strtoupper(substr($inscription->etudiant?->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($inscription->etudiant?->nom ?? '', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="student-name">
                                        {{ $inscription->etudiant?->prenom }} {{ $inscription->etudiant?->nom }}
                                    </div>
                                    @if($inscription->etudiant?->matricule)
                                        <div class="student-matricule">{{ $inscription->etudiant->matricule }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ optional($inscription->filiere)->nom ?? '—' }}</td>
                        <td>
                            @if($inscription->niveau)
                                <span class="badge-niveau">{{ $inscription->niveau }}</span>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $inscription->annee_academique }}</td>
                        <td>
                            @php
                                $map = [
                                    'valide'     => ['label' => 'Validée',    'class' => 'status-valide'],
                                    'rejete'     => ['label' => 'Rejetée',    'class' => 'status-rejete'],
                                    'en_attente' => ['label' => 'En attente', 'class' => 'status-attente'],
                                ];
                                $s = $map[$inscription->statut] ?? ['label' => $inscription->statut, 'class' => 'status-attente'];
                            @endphp
                            <span class="{{ $s['class'] }}">{{ $s['label'] }}</span>
                        </td>
                        <td>{{ $inscription->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="action-btns">
                                {{-- Valider / Rejeter --}}
                                @if($inscription->statut === 'en_attente')
                                    @can('valider', $inscription)
                                    <form action="{{ route('inscriptions.valider', $inscription) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-action btn-valider" title="Valider">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('inscriptions.rejeter', $inscription) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-action btn-rejeter" title="Rejeter"
                                                onclick="return confirm('Rejeter cette inscription ?')">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                    @endcan
                                @endif

                                {{-- Voir --}}
                                <a href="{{ route('inscriptions.show', $inscription) }}"
                                   class="btn-action btn-voir" title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- Modifier --}}
                                @can('update', $inscription)
                                <a href="{{ route('inscriptions.edit', $inscription) }}"
                                   class="btn-action btn-edit" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan

                                {{-- Supprimer --}}
                                @can('delete', $inscription)
                                <form action="{{ route('inscriptions.destroy', $inscription) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Supprimer"
                                            onclick="return confirm('Supprimer cette inscription ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="pagination-wrapper">
        {{ $inscriptions->withQueryString()->links() }}
    </div>
    @endif

</div>
@endsection