@extends('layouts.app')

@section('title', 'Enseignants')

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <div>
            <h1><i class="fa fa-chalkboard-teacher me-2" style="color:#6366f1"></i>Enseignants</h1>
            <p>{{ $enseignants->total() }} enseignant(s) trouvé(s)</p>
        </div>
        @can('create', \App\Models\Enseignant::class)
        <a href="{{ route('enseignants.create') }}" class="btn-submit" style="text-decoration:none">
            <i class="bi bi-plus-lg"></i> Nouvel enseignant
        </a>
        @endcan
    </div>

    {{-- Alertes --}}
    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
    @endif

    {{-- Filtres --}}
    <div class="filter-card" style="margin-bottom:20px">
        <form method="GET" action="{{ route('enseignants.index') }}" class="filter-form">
            <div class="filter-grid">

                <div class="filter-group">
                    <label>Recherche</label>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" class="form-control"
                               placeholder="Nom, prénom, email..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="filter-group">
                    <label>Grade</label>
                    <select name="grade" class="form-select">
                        <option value="">Tous les grades</option>
                        @foreach($grades as $key => $label)
                            <option value="{{ $key }}" {{ request('grade') === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Département</label>
                    <select name="departement_id" class="form-select">
                        <option value="">Tous les départements</option>
                        @foreach($departements as $d)
                            <option value="{{ $d->id }}" {{ request('departement_id') == $d->id ? 'selected' : '' }}>
                                {{ $d->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group" style="flex-direction:row;align-items:flex-end;gap:8px">
                    <button type="submit" class="btn-submit">
                        <i class="fa fa-filter"></i> Filtrer
                    </button>
                    <a href="{{ route('enseignants.index') }}" class="btn-cancel">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Tableau --}}
    @if($enseignants->isEmpty())
        <div class="empty-state">
            <i class="fa fa-chalkboard-teacher"></i>
            <p>Aucun enseignant trouvé</p>
            @can('create', \App\Models\Enseignant::class)
                <a href="{{ route('enseignants.create') }}" class="btn-submit mt-3">
                    <i class="bi bi-plus-lg"></i> Ajouter un enseignant
                </a>
            @endcan
        </div>
    @else
    <div class="table-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Enseignant</th>
                        <th>Grade</th>
                        <th>Département</th>
                        <th>Contact</th>
                        <th class="text-center">Matières</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enseignants as $enseignant)
                    <tr>
                        {{-- Enseignant --}}
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar">
                                    {{ strtoupper(substr($enseignant->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($enseignant->nom ?? '', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="student-name">{{ $enseignant->nom_complet }}</div>
                                    <div style="font-size:0.75rem;color:#64748b">{{ $enseignant->email }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Grade --}}
                        <td>
                            @php
                                $gradeConfig = match($enseignant->grade_enseignant) {
                                    'Professeur' => ['color' => '#f87171', 'bg' => 'rgba(248,113,113,0.1)'],
                                    'Docteur'    => ['color' => '#818cf8', 'bg' => 'rgba(129,140,248,0.1)'],
                                    default      => ['color' => '#34d399', 'bg' => 'rgba(52,211,153,0.1)'],
                                };
                            @endphp
                            <span style="background:{{ $gradeConfig['bg'] }};color:{{ $gradeConfig['color'] }};
                                         padding:3px 10px;border-radius:20px;font-size:0.78rem;font-weight:600">
                                {{ $enseignant->grade_enseignant ?? '—' }}
                            </span>
                        </td>

                        {{-- Département --}}
                        <td>
                            <span style="font-size:0.85rem;color:#94a3b8">
                                {{ optional($enseignant->departement)->nom ?? '—' }}
                            </span>
                        </td>

                        {{-- Contact --}}
                        <td>
                            @if($enseignant->telephone)
                                <span style="font-size:0.85rem;color:#94a3b8">
                                    <i class="bi bi-telephone-fill me-1" style="color:#34d399"></i>
                                    {{ $enseignant->telephone }}
                                </span>
                            @else
                                <span style="color:#475569">—</span>
                            @endif
                        </td>

                        {{-- Matières --}}
                        <td class="text-center">
                            <span class="badge-niveau">{{ $enseignant->matieres_count }}</span>
                        </td>

                        {{-- Actions --}}
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('enseignants.show', $enseignant) }}"
                                   class="btn-action btn-voir" title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @can('update', $enseignant)
                                <a href="{{ route('enseignants.edit', $enseignant) }}"
                                   class="btn-action btn-edit" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan
                                @can('delete', $enseignant)
                                <form action="{{ route('enseignants.destroy', $enseignant) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Supprimer"
                                            onclick="return confirm('Supprimer {{ $enseignant->nom_complet }} ?')">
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

        {{-- Pagination --}}
        @if($enseignants->hasPages())
        <div style="display:flex;justify-content:space-between;align-items:center;
                    padding:12px 20px;border-top:1px solid rgba(255,255,255,0.06)">
            <small style="color:#64748b">
                Affichage de <strong style="color:#e2e8f0">{{ $enseignants->firstItem() }}</strong>
                à <strong style="color:#e2e8f0">{{ $enseignants->lastItem() }}</strong>
                sur <strong style="color:#e2e8f0">{{ $enseignants->total() }}</strong>
            </small>
            {{ $enseignants->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
    @endif

</div>
@endsection