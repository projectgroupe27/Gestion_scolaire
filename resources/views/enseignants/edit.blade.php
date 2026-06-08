@extends('layouts.app')

@section('title', 'Modifier — ' . $enseignant->nom_complet)

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <a href="{{ route('enseignants.show', $enseignant) }}" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1><i class="bi bi-pencil me-2" style="color:#6366f1"></i>Modifier l'enseignant</h1>
            <p>{{ $enseignant->nom_complet }}</p>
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
        <form action="{{ route('enseignants.update', $enseignant) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Section 1 : Identité --}}
            <div class="form-section">
                <div class="section-title"><i class="fa fa-user"></i> Identité</div>
                <div class="form-grid">

                    <div class="form-group">
                        <label>Prénom <span class="required">*</span></label>
                        <input type="text" name="prenom"
                               class="form-control @error('prenom') is-invalid @enderror"
                               value="{{ old('prenom', $enseignant->prenom) }}">
                        @error('prenom')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nom <span class="required">*</span></label>
                        <input type="text" name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom', $enseignant->nom) }}">
                        @error('nom')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Sexe <span class="required">*</span></label>
                        <select name="sexe" class="form-select @error('sexe') is-invalid @enderror">
                            <option value="M" {{ old('sexe', $enseignant->sexe) === 'M' ? 'selected' : '' }}>Masculin</option>
                            <option value="F" {{ old('sexe', $enseignant->sexe) === 'F' ? 'selected' : '' }}>Féminin</option>
                        </select>
                        @error('sexe')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="text" name="telephone"
                               class="form-control @error('telephone') is-invalid @enderror"
                               value="{{ old('telephone', $enseignant->telephone) }}">
                        @error('telephone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Grade <span class="required">*</span></label>
                        <select name="grade_enseignant"
                                class="form-select @error('grade_enseignant') is-invalid @enderror">
                            @foreach($grades as $key => $label)
                                <option value="{{ $key }}"
                                    {{ old('grade_enseignant', $enseignant->grade_enseignant) === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('grade_enseignant')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Département</label>
                        <select name="departement_id"
                                class="form-select @error('departement_id') is-invalid @enderror">
                            <option value="">— Aucun département —</option>
                            @foreach($departements as $d)
                                <option value="{{ $d->id }}"
                                    {{ old('departement_id', $enseignant->departement_id) == $d->id ? 'selected' : '' }}>
                                    {{ $d->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('departement_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Section 2 : Compte --}}
            <div class="form-section">
                <div class="section-title"><i class="bi bi-shield-lock"></i> Compte utilisateur</div>
                <div class="form-grid">

                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $enseignant->email) }}">
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label style="color:#64748b">Mot de passe</label>
                        <input type="text" class="form-control" value="••••••••" disabled>
                        <small style="color:#64748b;font-size:0.75rem">
                            <i class="bi bi-info-circle me-1"></i>
                            Le mot de passe ne peut pas être modifié ici.
                        </small>
                    </div>

                </div>
            </div>

            {{-- Actions --}}
            <div class="form-actions">
                <a href="{{ route('enseignants.show', $enseignant) }}" class="btn-cancel">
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