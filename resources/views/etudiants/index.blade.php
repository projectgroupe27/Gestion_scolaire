@extends('layouts.app')

@section('title', 'Liste des Étudiants')

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <div>
            <h1><i class="fa fa-user-graduate me-2" style="color:#6366f1"></i>Étudiants</h1>
            <p>{{ $etudiants->total() }} étudiant(s) trouvé(s)</p>
        </div>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('etudiants.create') }}" class="btn-submit ms-auto">
                <i class="bi bi-person-plus-fill"></i> Nouvel étudiant
            </a>
        @endif
    </div>

    {{-- Alertes --}}
    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
    @endif

    {{-- Filtres --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('etudiants.index') }}" class="filter-form">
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
                        <option value="">Toutes les filières</option>
                        @foreach($filieres as $f)
                            <option value="{{ $f->id }}" {{ request('filiere_id') == $f->id ? 'selected' : '' }}>
                                {{ $f->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Sexe</label>
                    <select name="sexe" class="form-select">
                        <option value="">Tous</option>
                        <option value="M" {{ request('sexe') === 'M' ? 'selected' : '' }}>Masculin</option>
                        <option value="F" {{ request('sexe') === 'F' ? 'selected' : '' }}>Féminin</option>
                    </select>
                </div>

                <div class="filter-group" style="flex-direction:row;align-items:flex-end;gap:8px">
                    <button type="submit" class="btn-submit">
                        <i class="fa fa-filter"></i> Filtrer
                    </button>
                    <a href="{{ route('etudiants.index') }}" class="btn-cancel">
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
            @if(auth()->user()->isAdmin())
                <a href="{{ route('etudiants.create') }}" class="btn-submit mt-3">
                    <i class="bi bi-person-plus-fill"></i> Ajouter le premier étudiant
                </a>
            @endif
        </div>
    @else
    <div class="table-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Matricule</th>
                        <th>Contact</th>
                        <th>Inscription active</th>
                        <th class="text-center">Statut</th>
                        <th class="text-center">Notes</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($etudiants as $etudiant)
                    @php
                        $statut   = $etudiant->inscriptionActive?->statut ?? 'non_inscrit';
                        $statuts  = [
                            'valide'      => ['label' => 'Validée',     'class' => 'status-valide'],
                            'en_attente'  => ['label' => 'En attente',  'class' => 'status-attente'],
                            'rejete'      => ['label' => 'Rejetée',     'class' => 'status-rejete'],
                            'non_inscrit' => ['label' => 'Non inscrit', 'class' => 'status-attente'],
                        ];
                        $s = $statuts[$statut] ?? $statuts['non_inscrit'];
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
                                    @if($etudiant->user?->email)
                                        <div class="student-matricule">{{ $etudiant->user->email }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- Matricule --}}
                        <td>
                            @if($etudiant->matricule)
                                <span class="badge-niveau">{{ $etudiant->matricule }}</span>
                            @else
                                <span style="color:#475569">—</span>
                            @endif
                        </td>

                        {{-- Contact --}}
                        <td>
                            @if($etudiant->telephone)
                                <span style="font-size:0.85rem;color:#94a3b8">
                                    <i class="bi bi-telephone-fill me-1" style="color:#34d399"></i>
                                    {{ $etudiant->telephone }}
                                </span>
                            @else
                                <span style="color:#475569">—</span>
                            @endif
                        </td>

                        {{-- Inscription active --}}
                        <td>
                            @if($etudiant->inscriptionActive)
                                <div class="student-name" style="font-size:0.85rem">
                                    {{ optional($etudiant->inscriptionActive->filiere)->nom ?? '—' }}
                                </div>
                                <div class="student-matricule">
                                    {{ $etudiant->inscriptionActive->niveau ?? '—' }}
                                    · {{ $etudiant->inscriptionActive->annee_academique }}
                                </div>
                            @else
                                <span style="color:#475569;font-size:0.85rem">Non inscrit</span>
                            @endif
                        </td>

                        {{-- Statut --}}
                        <td class="text-center">
                            <span class="{{ $s['class'] }}">{{ $s['label'] }}</span>
                        </td>

                        {{-- Notes --}}
                        <td class="text-center">
                            <span class="badge-niveau">{{ $etudiant->notes_count }}</span>
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('etudiants.show', $etudiant) }}"
                                   class="btn-action btn-voir" title="Voir le profil">
                                    <i class="bi bi-eye"></i>
                                </a>

                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('etudiants.edit', $etudiant) }}"
                                       class="btn-action btn-edit" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <button type="button"
                                            class="btn-action btn-delete btn-archiver"
                                            data-id="{{ $etudiant->id }}"
                                            data-nom="{{ $etudiant->prenom }} {{ $etudiant->nom }}"
                                            title="Archiver">
                                        <i class="bi bi-archive"></i>
                                    </button>

                                    <form id="delete-{{ $etudiant->id }}"
                                          action="{{ route('etudiants.destroy', $etudiant) }}"
                                          method="POST" class="d-none">
                                        @csrf @method('DELETE')
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{--  Pagination style cohérent --}}
        @if($etudiants->hasPages())
        <div style="display:flex;justify-content:space-between;align-items:center;
                    padding:12px 20px;border-top:1px solid rgba(255,255,255,0.06)">
            <small style="color:#64748b">
                Affichage de <strong style="color:#e2e8f0">{{ $etudiants->firstItem() }}</strong>
                à <strong style="color:#e2e8f0">{{ $etudiants->lastItem() }}</strong>
                sur <strong style="color:#e2e8f0">{{ $etudiants->total() }}</strong>
            </small>
            {{ $etudiants->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
        @endif

    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.btn-archiver').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const id  = this.dataset.id;
        const nom = this.dataset.nom;

        if (confirm(`Archiver l'étudiant ${nom} ?\n\nSes données seront conservées.`)) {
            document.getElementById('delete-' + id).submit();
        }
    });
});
</script>
@endpush