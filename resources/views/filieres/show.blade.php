@extends('layouts.app')
@section('title', 'Détail filière')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="page-wrapper">
        <div class="page-header">
            <a href="{{ route('entites.show', $filiere->entite) }}" class="back-btn"><i class="bi bi-arrow-left"></i></a>
            <div>
                <h1><i class="fa fa-book-open me-2" style="color:#6366f1"></i>{{ $filiere->nom }}</h1>
                <p>
                    @if ($filiere->entite)
                        <span class="badge-niveau me-1">{{ $filiere->entite->sigle }}</span>
                    @endif
                    {{ optional($filiere->departement)->nom ?? '—' }}
                </p>
            </div>
             <a href="{{ route('filieres.create') }}" class="btn-submit ms-auto">
                <i class="bi bi-plus-lg"></i> Nouvelle filière
            </a>
            <a href="{{ route('filieres.edit', $filiere) }}" class="btn-action btn-edit ms-auto"
                style="width:auto;padding:8px 16px;gap:6px;text-decoration:none">
                <i class="bi bi-pencil"></i> Modifier
            </a>
        </div>
        <div class="show-grid">
            <div class="show-card">
                <div class="show-card-header"><i class="bi bi-info-circle"></i> Informations</div>
                <div class="show-card-body">
                    <div class="show-field-group">
                        <div class="show-field">
                            <span class="show-label">Nom</span>
                            <span class="show-value">{{ $filiere->nom }}</span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Entité</span>
                            <span class="show-value">{{ optional($filiere->entite)->nom ?? '—' }}</span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Département</span>
                            <span class="show-value">{{ optional($filiere->departement)->nom ?? '—' }}</span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Niveau</span>
                            <span class="show-value"><span class="badge-niveau">{{ $filiere->niveau }}</span></span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Durée</span>
                            <span class="show-value">{{ $filiere->duree_annees }} an(s)</span>
                        </div>
                        <div class="show-field">
                            <span class="show-label">Crédits totaux</span>
                            <span class="show-value">{{ $matieres->flatten()->sum('credit') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="show-card">
                <div class="show-card-header"><i class="fa fa-book"></i> Matières par semestre</div>
                <div class="show-card-body">
                    @if ($matieres->isEmpty())
                        <p style="color:#475569;font-size:0.88rem">Aucune matière enregistrée.</p>
                    @else
                        @foreach ($matieres as $semestre => $listeMatieres)
                            <div style="margin-bottom:16px">
                                <div
                                    style="font-size:0.78rem;font-weight:600;color:#6366f1;text-transform:uppercase;
                                        letter-spacing:0.06em;margin-bottom:8px;border-bottom:1px solid rgba(99,102,241,0.2);padding-bottom:4px">
                                    {{ $semestre }}
                                </div>
                                @foreach ($listeMatieres as $matiere)
                                    <div
                                        style="display:flex;justify-content:space-between;align-items:center;
                                        padding:6px 0;border-bottom:1px solid rgba(255,255,255,0.04)">
                                        <span style="font-size:0.85rem;color:#cbd5e1">{{ $matiere->nom }}</span>
                                        <span class="badge-niveau">{{ $matiere->credit }} cr.</span>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
