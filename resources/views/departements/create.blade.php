@extends('layouts.app')
@section('title', 'Nouveau département')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush
@section('content')
<div class="page-wrapper">
    <div class="page-header">
        <a href="{{ route('departements.index') }}" class="back-btn"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h1><i class="bi bi-diagram-3 me-2" style="color:#6366f1"></i>Nouveau département</h1>
            <p>Créer un nouveau département</p>
        </div>
    </div>
    <div class="form-card">
        <form action="{{ route('departements.store') }}" method="POST">
            @csrf
            <div class="form-section">
                <div class="section-title"><i class="bi bi-diagram-3"></i> Informations</div>
                <div class="form-grid">
                    <div class="form-group span-2">
                        <label for="nom">Nom <span class="required">*</span></label>
                        <input type="text" name="nom" id="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}" placeholder="ex: Mathématique">
                        @error('nom')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group span-2">
                        <label for="personnel_id">Responsable</label>
                        <select name="personnel_id" id="personnel_id"
                                class="form-select @error('personnel_id') is-invalid @enderror">
                            <option value="">— Aucun responsable —</option>
                            @foreach($personnels as $personnel)
                                <option value="{{ $personnel->id }}" {{ old('personnel_id') == $personnel->id ? 'selected' : '' }}>
                                    {{ $personnel->prenom }} {{ $personnel->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('personnel_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <a href="{{ route('departements.index') }}" class="btn-cancel"><i class="bi bi-x-lg"></i> Annuler</a>
                <button type="submit" class="btn-submit"><i class="bi bi-check-lg"></i> Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection