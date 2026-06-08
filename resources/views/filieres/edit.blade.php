@extends('layouts.app')
@section('title', 'Modifier filière')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush
@section('content')
<div class="page-wrapper">
    <div class="page-header">
        <a href="{{ route('filieres.index') }}" class="back-btn"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h1><i class="fa fa-book-open me-2" style="color:#6366f1"></i>Modifier la filière</h1>
            <p>{{ $filiere->nom }}</p>
        </div>
    </div>
    <div class="form-card">
        <form action="{{ route('filieres.update', $filiere) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-section">
                <div class="section-title"><i class="fa fa-book-open"></i> Informations</div>
                <div class="form-grid">
                    <div class="form-group span-2">
                        <label for="nom">Nom <span class="required">*</span></label>
                        <input type="text" name="nom" id="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom', $filiere->nom) }}">
                        @error('nom')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="entite_id">Entité</label>
                        <select name="entite_id" id="entite_id" class="form-select">
                            <option value="">— Sélectionner une entité —</option>
                            @foreach($entites as $entite)
                                <option value="{{ $entite->id }}"
                                    {{ old('entite_id', $filiere->entite_id) == $entite->id ? 'selected' : '' }}>
                                    {{ $entite->nom }} ({{ $entite->sigle }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="departement_id">Département</label>
                        <select name="departement_id" id="departement_id" class="form-select">
                            <option value="">— Sélectionner un département —</option>
                            @foreach($departements as $departement)
                                <option value="{{ $departement->id }}"
                                    {{ old('departement_id', $filiere->departement_id) == $departement->id ? 'selected' : '' }}>
                                    {{ $departement->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="niveau">Niveau <span class="required">*</span></label>
                        <select name="niveau" id="niveau" class="form-select">
                            @foreach(['Licence', 'Master', 'Doctorat'] as $niv)
                                <option value="{{ $niv }}" {{ old('niveau', $filiere->niveau) === $niv ? 'selected' : '' }}>{{ $niv }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="duree_annees">Durée (années) <span class="required">*</span></label>
                        <input type="number" name="duree_annees" id="duree_annees"
                               class="form-control" value="{{ old('duree_annees', $filiere->duree_annees) }}" min="1" max="8">
                    </div>
                    <div class="form-group">
                        <label for="nbre_credits">Nombre de crédits <span class="required">*</span></label>
                        <input type="number" name="nbre_credits" id="nbre_credits"
                               class="form-control" value="{{ old('nbre_credits', $filiere->nbre_credits) }}" min="1">
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <a href="{{ route('filieres.index') }}" class="btn-cancel"><i class="bi bi-x-lg"></i> Annuler</a>
                <button type="submit" class="btn-submit"><i class="bi bi-check-lg"></i> Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endsection