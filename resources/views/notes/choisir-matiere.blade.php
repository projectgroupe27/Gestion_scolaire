@extends('layouts.app')
@section('title', 'Saisie des notes — Choisir une matière')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="page-wrapper">

        <div class="page-header">
            <a href="{{ route('notes.choisir-filiere', $entite) }}" class="back-btn"><i class="bi bi-arrow-left"></i></a>
            <div>
                <h1><i class="fa fa-pen me-2" style="color:#6366f1"></i>Saisie des notes</h1>
                <p>Étape 3 sur 3 — Choisir une matière · <span style="color:#818cf8">{{ $filiere->nom }}</span></p>
            </div>
        </div>

        {{-- Fil d'Ariane --}}
        <div class="breadcrumb-steps">
            <a href="{{ route('notes.choisir-entite') }}" class="step done"><i class="bi bi-building"></i>
                {{ $entite->sigle ?? 'Entité' }}</a>
            <i class="bi bi-chevron-right step-sep"></i>
            <a href="{{ route('notes.choisir-filiere', $entite) }}" class="step done"><i class="fa fa-book-open"></i>
                Filière</a>
            <i class="bi bi-chevron-right step-sep"></i>
            <span class="step active"><i class="fa fa-book"></i> Matière</span>
            <i class="bi bi-chevron-right step-sep"></i>
            <span class="step"><i class="fa fa-pen"></i> Saisie</span>
        </div>

        {{-- Filtre semestre --}}
        <div class="filter-card" style="margin-bottom:20px">
            <form method="GET" class="filter-form">
                <div class="filter-grid" style="grid-template-columns:300px auto">
                    <div class="filter-group">
                        <label>Filtrer par semestre</label>
                        <select name="semestre_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Tous les semestres</option>
                            @foreach ($semestres as $semestre)
                                <option value="{{ $semestre->id }}" {{ $semestreId == $semestre->id ? 'selected' : '' }}>
                                    {{ $semestre->code }} — {{ $semestre->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        </div>

        @if ($matieres->isEmpty())
            <div class="empty-state">
                <i class="fa fa-book"></i>
                <p>Aucune matière trouvée</p>
            </div>
        @else
            <div class="choice-grid">
                @foreach ($matieres as $matiere)
                    <a href="{{ route('notes.saisie', $matiere) }}" class="choice-card">
                        <div class="choice-icon bg3"><i class="fa fa-book"></i></div>
                        <div class="choice-info">
                            <div class="choice-title">{{ $matiere->nom }}</div>
                            <div class="choice-sub">
                                @if ($matiere->code)
                                    <span class="badge-niveau me-1">{{ $matiere->code }}</span>
                                @endif
                                @if ($matiere->semestre)
                                    {{ $matiere->semestre->nom }}
                                @endif
                                · {{ $matiere->credit }} crédit(s)
                            </div>
                            <div class="choice-count">
                                <i class="fa fa-user-graduate"></i> {{ $matiere->notes_count }} note(s) saisie(s)
                                @if ($matiere->enseignant)
                                    · <i class="fa fa-chalkboard-teacher"></i> {{ optional($matiere->enseignant)->prenom . ' ' . optional($matiere->enseignant)->nom }}
                                @endif
                            </div>
                        </div>
                        <i class="bi bi-chevron-right choice-arrow"></i>
                    </a>
                @endforeach
            </div>
        @endif

    </div>
@endsection
