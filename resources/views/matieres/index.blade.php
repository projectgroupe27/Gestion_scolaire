@extends('layouts.app')

@section('title', 'Matières')

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <div>
            @if(auth()->user()->isEnseignant())
                <h1><i class="fa fa-book me-2" style="color:#6366f1"></i>Mes matières</h1>
                <p>{{ $matieres->total() }} matière(s) assignée(s)</p>
            @else
                <h1><i class="fa fa-book me-2" style="color:#6366f1"></i>Matières</h1>
                <p>{{ $matieres->total() }} matière(s) trouvée(s)</p>
            @endif
        </div>
        @can('create', \App\Models\Matiere::class)
        <a href="{{ route('matieres.create') }}" class="btn-submit" style="text-decoration:none">
            <i class="bi bi-plus-lg"></i> Nouvelle matière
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
        <form method="GET" action="{{ route('matieres.index') }}" class="filter-form">
            <div class="filter-grid">

                <div class="filter-group">
                    <label>Recherche</label>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" class="form-control"
                               placeholder="Nom ou code..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Filtre filière masqué pour l'enseignant --}}
                @unless(auth()->user()->isEnseignant())
                <div class="filter-group">
                    <label>Filière</label>
                    <select name="filiere_id" class="form-select">
                        <option value="">Toutes les filières</option>
                        @foreach($filieres as $f)
                            <option value="{{ $f->id }}" {{ request('filiere_id') == $f->id ? 'selected' : '' }}>
                                {{ $f->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endunless

                <div class="filter-group">
                    <label>Semestre</label>
                    <select name="semestre_id" class="form-select">
                        <option value="">Tous les semestres</option>
                        @foreach($semestres as $s)
                            <option value="{{ $s->id }}" {{ request('semestre_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group" style="flex-direction:row;align-items:flex-end;gap:8px">
                    <button type="submit" class="btn-submit">
                        <i class="fa fa-filter"></i> Filtrer
                    </button>
                    <a href="{{ route('matieres.index') }}" class="btn-cancel">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Tableau --}}
    @if($matieres->isEmpty())
        <div class="empty-state">
            <i class="fa fa-book"></i>
            @if(auth()->user()->isEnseignant())
                <p>Aucune matière ne vous est assignée</p>
                <small>Contactez l'administration pour plus d'informations</small>
            @else
                <p>Aucune matière trouvée</p>
                @can('create', \App\Models\Matiere::class)
                    <a href="{{ route('matieres.create') }}" class="btn-submit mt-3">
                        <i class="bi bi-plus-lg"></i> Ajouter une matière
                    </a>
                @endcan
            @endif
        </div>
    @else
    <div class="table-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Matière</th>
                        <th>Filière</th>
                        <th>Semestre</th>
                        <th class="text-center">Crédits</th>
                        {{-- Colonne enseignant masquée pour l'enseignant --}}
                        @unless(auth()->user()->isEnseignant())
                        <th>Enseignant</th>
                        @endunless
                        <th class="text-center">Notes</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($matieres as $matiere)
                    <tr>
                        {{-- Matière --}}
                        <td>
                            <div class="student-name">{{ $matiere->nom }}</div>
                            <div style="font-size:0.75rem;color:#64748b;margin-top:3px">
                                <span class="badge-niveau">{{ $matiere->code }}</span>
                            </div>
                        </td>

                        {{-- Filière --}}
                        <td>
                            <span style="font-size:0.85rem;color:#94a3b8">
                                {{ optional($matiere->filiere)->nom ?? '—' }}
                            </span>
                        </td>

                        {{-- Semestre --}}
                        <td>
                            @if($matiere->semestre)
                                <span style="background:rgba(99,102,241,0.1);color:#818cf8;
                                             padding:3px 10px;border-radius:20px;font-size:0.75rem">
                                    {{ $matiere->semestre->nom }}
                                </span>
                            @else
                                <span style="color:#475569">—</span>
                            @endif
                        </td>

                        {{-- Crédits --}}
                        <td class="text-center">
                            <span class="badge-niveau">{{ $matiere->credit }}</span>
                        </td>

                        {{-- Enseignant masqué pour l'enseignant --}}
                        @unless(auth()->user()->isEnseignant())
                        <td>
                            @if($matiere->enseignant)
                                <div class="student-cell">
                                    <div class="student-avatar" style="width:30px;height:30px;font-size:0.75rem">
                                        {{ strtoupper(substr($matiere->enseignant->name ?? '?', 0, 1)) }}
                                    </div>
                                    <div style="font-size:0.85rem;color:#e2e8f0">
                                        {{ $matiere->enseignant->name }}
                                    </div>
                                </div>
                            @else
                                <span class="status-attente">Non affecté</span>
                            @endif
                        </td>
                        @endunless

                        {{-- Notes --}}
                        <td class="text-center">
                            <span class="badge-niveau">{{ $matiere->notes_count }}</span>
                        </td>

                        {{-- Actions --}}
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">

                                {{-- Voir --}}
                                <a href="{{ route('matieres.show', $matiere) }}"
                                   class="btn-action btn-voir" title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- Saisir les notes --}}
                                @can('create', \App\Models\Note::class)
                                <a href="{{ route('notes.saisie', $matiere) }}"
                                   class="btn-action btn-edit" title="Saisir les notes"
                                   style="color:#818cf8;border-color:rgba(129,140,248,0.3)">
                                    <i class="fa fa-pen"></i>
                                </a>
                                @endcan

                                {{-- Modifier — admin/personnel uniquement --}}
                                @can('update', $matiere)
                                @unless(auth()->user()->isEnseignant())
                                <a href="{{ route('matieres.edit', $matiere) }}"
                                   class="btn-action btn-edit" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endunless
                                @endcan

                                {{-- Supprimer — admin uniquement --}}
                                @can('delete', $matiere)
                                <form action="{{ route('matieres.destroy', $matiere) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Supprimer"
                                            onclick="return confirm('Supprimer la matière {{ $matiere->nom }} ?')">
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
        @if($matieres->hasPages())
        <div style="display:flex;justify-content:space-between;align-items:center;
                    padding:12px 20px;border-top:1px solid rgba(255,255,255,0.06)">
            <small style="color:#64748b">
                Affichage de <strong style="color:#e2e8f0">{{ $matieres->firstItem() }}</strong>
                à <strong style="color:#e2e8f0">{{ $matieres->lastItem() }}</strong>
                sur <strong style="color:#e2e8f0">{{ $matieres->total() }}</strong>
            </small>
            {{ $matieres->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
        @endif

    </div>
    @endif

</div>
@endsection