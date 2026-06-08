@extends('layouts.app')

@section('title', 'Modifier — ' . $matiere->nom)

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <a href="{{ route('matieres.show', $matiere) }}" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1><i class="bi bi-pencil me-2" style="color:#6366f1"></i>Modifier la matière</h1>
            <p>{{ $matiere->nom }} — {{ $matiere->code }}</p>
        </div>
    </div>

    {{-- Erreurs --}}
    @if($errors->any())
        <div class="alert-error">
            <i class="bi bi-exclamation-circle-fill mt-1"></i>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif

    <div class="form-card">
        <form action="{{ route('matieres.update', $matiere) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-section">
                <div class="section-title">
                    <i class="fa fa-book"></i> Informations de la matière
                </div>
                <div class="form-grid">

                    <div class="form-group">
                        <label>Code <span class="required">*</span></label>
                        <input type="text" name="code"
                               class="form-control @error('code') is-invalid @enderror"
                               value="{{ old('code', $matiere->code) }}">
                        @error('code')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nom <span class="required">*</span></label>
                        <input type="text" name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom', $matiere->nom) }}">
                        @error('nom')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Filière <span class="required">*</span></label>
                        <select name="filiere_id"
                                class="form-select @error('filiere_id') is-invalid @enderror">
                            <option value="">— Sélectionner une filière —</option>
                            @foreach($filieres as $f)
                                <option value="{{ $f->id }}"
                                    {{ old('filiere_id', $matiere->filiere_id) == $f->id ? 'selected' : '' }}>
                                    {{ $f->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('filiere_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Crédits <span class="required">*</span></label>
                        <input type="number" name="credit"
                               class="form-control @error('credit') is-invalid @enderror"
                               value="{{ old('credit', $matiere->credit) }}" min="1" max="10">
                        @error('credit')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group span-2">
                        <label>Enseignant</label>
                        <select name="enseignant_id"
                                class="form-select @error('enseignant_id') is-invalid @enderror">
                            <option value="">— Aucun enseignant —</option>
                            @foreach($enseignants as $e)
                                <option value="{{ $e->id }}"
                                    {{ old('enseignant_id', $matiere->enseignant_id) == $e->id ? 'selected' : '' }}>
                                    {{ $e->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('enseignant_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('matieres.show', $matiere) }}" class="btn-cancel">
                    <i class="bi bi-x-lg"></i> Annuler
                </a>
                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-lg"></i> Enregistrer les modifications
                </button>
            </div>

        </form>
    </div>

</div>
@endsection