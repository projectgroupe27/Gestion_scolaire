@extends('layouts.app')
@section('title', 'Nouvelle entité')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush
@section('content')
<div class="page-wrapper">
    <div class="page-header">
        <a href="{{ route('entites.index') }}" class="back-btn"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h1><i class="bi bi-building me-2" style="color:#6366f1"></i>Nouvelle entité</h1>
            <p>Créer une nouvelle entité académique</p>
        </div>
    </div>
    @if($errors->any())
        <div class="alert-error max-w-780">
            <i class="bi bi-exclamation-circle-fill"></i>
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    <div class="form-card">
        <form action="{{ route('entites.store') }}" method="POST">
            @csrf
            <div class="form-section">
                <div class="section-title"><i class="bi bi-building"></i> Informations</div>
                <div class="form-grid">
                    <div class="form-group span-2">
                        <label for="nom">Nom <span class="required">*</span></label>
                        <input type="text" name="nom" id="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}"
                               placeholder="ex: Faculté des Sciences et Techniques">
                        @error('nom')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="sigle">Sigle</label>
                        <input type="text" name="sigle" id="sigle"
                               class="form-control @error('sigle') is-invalid @enderror"
                               value="{{ old('sigle') }}" placeholder="ex: FAST">
                        @error('sigle')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="code">Code</label>
                        <input type="text" name="code" id="code"
                               class="form-control @error('code') is-invalid @enderror"
                               value="{{ old('code') }}" placeholder="ex: FAST-UAC">
                        @error('code')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group span-2">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Description de l'entité...">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <a href="{{ route('entites.index') }}" class="btn-cancel"><i class="bi bi-x-lg"></i> Annuler</a>
                <button type="submit" class="btn-submit"><i class="bi bi-check-lg"></i> Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection