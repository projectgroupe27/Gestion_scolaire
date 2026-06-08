@extends('layouts.app')

@section('title', 'Modifier — ' . $user->name)

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <a href="{{ route('users.show', $user) }}" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1><i class="bi bi-pencil me-2" style="color:#6366f1"></i>Modifier l'utilisateur</h1>
            <p>{{ $user->name }} — {{ ucfirst($user->role) }}</p>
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
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Section 1 : Identité --}}
            <div class="form-section">
                <div class="section-title">
                    <i class="fa fa-user"></i> Identité
                </div>
                <div class="form-grid">

                    <div class="form-group">
                        <label>Prénom <span class="required">*</span></label>
                        @php
                            $profil = $user->enseignant ?? $user->personnel ?? $user->etudiant;
                            $prenom = old('prenom', $profil?->prenom ?? '');
                            $nom    = old('nom',    $profil?->nom    ?? '');
                            $sexe   = old('sexe',   $profil?->sexe   ?? '');
                            $tel    = old('telephone', $profil?->telephone ?? '');
                        @endphp
                        <input type="text" name="prenom"
                               class="form-control @error('prenom') is-invalid @enderror"
                               value="{{ $prenom }}">
                        @error('prenom')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nom <span class="required">*</span></label>
                        <input type="text" name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ $nom }}">
                        @error('nom')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Sexe <span class="required">*</span></label>
                        <select name="sexe" class="form-select @error('sexe') is-invalid @enderror">
                            <option value="M" {{ $sexe === 'M' ? 'selected' : '' }}>Masculin</option>
                            <option value="F" {{ $sexe === 'F' ? 'selected' : '' }}>Féminin</option>
                        </select>
                        @error('sexe')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="text" name="telephone"
                               class="form-control @error('telephone') is-invalid @enderror"
                               value="{{ $tel }}">
                        @error('telephone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Section 2 : Compte --}}
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-shield-lock"></i> Compte utilisateur
                </div>
                <div class="form-grid">

                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}">
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Rôle</label>
                        <input type="text" class="form-control"
                               value="{{ ucfirst($user->role) }}" disabled>
                        <small style="color:#64748b;font-size:0.75rem">
                            <i class="bi bi-info-circle me-1"></i>
                            Le rôle ne peut pas être modifié ici.
                        </small>
                    </div>

                </div>
            </div>

            {{-- Actions --}}
            <div class="form-actions">
                <a href="{{ route('users.show', $user) }}" class="btn-cancel">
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