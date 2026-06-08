@extends('layouts.app')
@section('title', 'Détail département')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush
@section('content')
<div class="page-wrapper">
    <div class="page-header">
        <a href="{{ route('departements.index') }}" class="back-btn"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h1><i class="bi bi-diagram-3 me-2" style="color:#6366f1"></i>{{ $departement->nom }}</h1>
            <p>Détail du département</p>
        </div>
        <a href="{{ route('departements.edit', $departement) }}"
           class="btn-action btn-edit ms-auto" style="width:auto;padding:8px 16px;gap:6px;text-decoration:none">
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
                        <span class="show-value">{{ $departement->nom }}</span>
                    </div>
                    <div class="show-field">
                        <span class="show-label">Responsable</span>
                        <span class="show-value">{{ optional($departement->personnel)->nom ?? '—' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="show-card">
            <div class="show-card-header"><i class="fa fa-book-open"></i> Filières ({{ $departement->filieres->count() }})</div>
            <div class="show-card-body">
                @if($departement->filieres->isEmpty())
                    <p style="color:#475569;font-size:0.88rem">Aucune filière rattachée.</p>
                @else
                    <div class="show-field-group">
                        @foreach($departement->filieres as $filiere)
                        <div class="show-field">
                            <span class="show-value">
                                <a href="{{ route('filieres.show', $filiere) }}" style="color:#818cf8;text-decoration:none">
                                    {{ $filiere->nom }}
                                </a>
                            </span>
                            <span class="show-label">
                                <span class="badge-niveau">{{ $filiere->niveau }}</span>
                                — {{ $filiere->matieres_count ?? 0 }} matière(s)
                                @if($filiere->entite) | {{ $filiere->entite->sigle }} @endif
                            </span>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection