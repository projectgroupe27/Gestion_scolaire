@extends('layouts.app')
@section('title', 'Détail entité')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush
@section('content')
<div class="page-wrapper">
    <div class="page-header">
        <a href="{{ route('entites.index') }}" class="back-btn"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h1><i class="bi bi-building me-2" style="color:#6366f1"></i>{{ $entite->nom }}</h1>
            <p>{{ $entite->sigle }} @if($entite->code) — {{ $entite->code }} @endif</p>
        </div>
        <div class="d-flex gap-2 ms-auto">
            <a href="{{ route('entites.edit', $entite) }}" class="btn-action btn-edit" style="width:auto;padding:8px 16px;gap:6px;text-decoration:none">
                <i class="bi bi-pencil"></i> Modifier
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif

    <div class="show-grid">
        <div class="show-card">
            <div class="show-card-header"><i class="bi bi-info-circle"></i> Informations</div>
            <div class="show-card-body">
                <div class="show-field-group">
                    <div class="show-field">
                        <span class="show-label">Nom</span>
                        <span class="show-value">{{ $entite->nom }}</span>
                    </div>
                    <div class="show-field">
                        <span class="show-label">Sigle</span>
                        <span class="show-value">{{ $entite->sigle ?? '—' }}</span>
                    </div>
                    <div class="show-field">
                        <span class="show-label">Code</span>
                        <span class="show-value">{{ $entite->code ?? '—' }}</span>
                    </div>
                    <div class="show-field">
                        <span class="show-label">Description</span>
                        <span class="show-value">{{ $entite->description ?? '—' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="show-card">
            <div class="show-card-header"><i class="fa fa-book-open"></i> Filières ({{ $entite->filieres->count() }})</div>
            <div class="show-card-body">
                @if($entite->filieres->isEmpty())
                    <p style="color:#475569;font-size:0.88rem">Aucune filière rattachée.</p>
                @else
                    <div class="show-field-group">
                        @foreach($entite->filieres as $filiere)
                        <div class="show-field">
                            <span class="show-value">
                                <a href="{{ route('filieres.show', $filiere) }}" style="color:#818cf8;text-decoration:none">
                                    {{ $filiere->nom }}
                                </a>
                            </span>
                            <span class="show-label">
                                <span class="badge-niveau">{{ $filiere->niveau }}</span>
                                {{ optional($filiere->departement)->nom ?? '—' }}
                                — {{ $filiere->matieres_count ?? 0 }} matière(s)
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