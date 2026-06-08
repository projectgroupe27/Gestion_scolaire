@extends('layouts.app')

@section('title', 'Mes données personnelles')

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="page-wrapper">

        {{-- En-tête --}}
        <div class="page-header">
            <a href="{{ route('etudiants.dashboard') }}" class="back-btn">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1><i class="bi bi-person-vcard-fill me-2" style="color:#6366f1"></i>Données personnelles</h1>
                <p>Consultez et mettez à jour vos informations</p>
            </div>
        </div>

        {{-- Alertes --}}
        @if (session('success'))
            <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
        @endif

        <div class="show-grid">

            {{-- Colonne gauche : Photo + infos rapides --}}
            <div class="show-card">
                <div class="show-card-header">
                    <i class="fa fa-user"></i> Mon profil
                </div>
                <div class="show-card-body" style="text-align:center">

                    {{-- Photo --}}
                    <div style="margin-bottom:20px">
                        <img src="{{ $etudiant->photo_url }}" alt="Photo de profil"
                            style="width:100px;height:100px;border-radius:20px;object-fit:cover;
                                border:3px solid rgba(99,102,241,0.3)">
                    </div>

                    <div style="font-size:1.1rem;font-weight:700;color:#e2e8f0;margin-bottom:4px">
                        {{ $etudiant->prenom }} {{ $etudiant->nom }}
                    </div>

                    @if ($etudiant->matricule)
                        <div style="margin-bottom:16px">
                            <span class="badge-niveau">{{ $etudiant->matricule }}</span>
                        </div>
                    @endif

                    <div style="text-align:left">
                        <div class="show-field-group">
                            <div class="show-field">
                                <span class="show-label">Email</span>
                                <span class="show-value">{{ $etudiant->email ?? ($etudiant->user?->email ?? '—') }}</span>
                            </div>
                            <div class="show-field">
                                <span class="show-label">Téléphone</span>
                                <span class="show-value">{{ $etudiant->telephone ?? '—' }}</span>
                            </div>
                            <div class="show-field">
                                <span class="show-label">Sexe</span>
                                <span class="show-value">{{ $etudiant->sexe === 'M' ? 'Masculin' : 'Féminin' }}</span>
                            </div>
                            <div class="show-field">
                                <span class="show-label">Date de naissance</span>
                                <span class="show-value">
                                    {{ $etudiant->date_naissance?->format('d/m/Y') ?? '—' }}
                                </span>
                            </div>
                            <div class="show-field">
                                <span class="show-label">Âge</span>
                                <span class="show-value">{{ $etudiant->age ?? '—' }} ans</span>
                            </div>
                            <div class="show-field">
                                <span class="show-label">Lieu de naissance</span>
                                <span class="show-value">{{ $etudiant->lieu_naissance ?? '—' }}</span>
                            </div>
                            <div class="show-field">
                                <span class="show-label">Nationalité</span>
                                <span class="show-value">{{ $etudiant->nationalite ?? '—' }}</span>
                            </div>
                            <div class="show-field">
                                <span class="show-label">Résidence actuelle</span>
                                <span class="show-value">{{ $etudiant->residence_actuelle ?? '—' }}</span>
                            </div>
                            <div class="show-field">
                                <span class="show-label">Acte de naissance</span>
                                <span class="show-value">
                                    @if ($etudiant->acte_naissance)
                                        <a href="{{ Storage::url($etudiant->acte_naissance) }}" target="_blank"
                                            class="btn-voir-detail" style="display:inline-flex;margin-top:4px">
                                            <i class="bi bi-file-earmark-text"></i> Voir
                                        </a>
                                    @else
                                        <span style="color:#475569">Non soumis</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Colonne droite : Formulaire modification --}}
            <div class="form-card" style="max-width:100%">
                <form action="{{ route('etudiant.profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Informations personnelles --}}
                    <div class="form-section">
                        <div class="section-title"><i class="fa fa-user"></i> Modifier mes informations</div>
                        <div class="form-grid">

                            {{-- Champs en lecture seule --}}
                            <div class="form-group">
                                <label>Nom</label>
                                <div class="form-control" style="opacity:0.5;cursor:not-allowed">
                                    {{ $etudiant->getRawOriginal('nom') ?? '—' }}
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Prénom</label>
                                <div class="form-control" style="opacity:0.5;cursor:not-allowed">
                                    {{ $etudiant->getRawOriginal('prenom') ?? '—' }}
                                </div>
                            </div>

                            <div class="form-group span-2">
                                <label>Lieu de naissance</label>
                                <div class="form-control" style="opacity:0.5;cursor:not-allowed">
                                    {{ $etudiant->lieu_naissance ?? '—' }}
                                </div>
                                <small style="color:#475569;font-size:0.78rem;margin-top:4px">
                                    <i class="bi bi-lock-fill me-1"></i>Ces champs ne peuvent pas être modifiés. Contactez
                                    l'administration.
                                </small>
                            </div>

                            {{-- Champs modifiables --}}
                            <div class="form-group">
                                <label for="telephone">Téléphone</label>
                                <input type="text" name="telephone" id="telephone"
                                    class="form-control @error('telephone') is-invalid @enderror"
                                    value="{{ old('telephone', $etudiant->telephone) }}" placeholder="+229 XX XX XX XX">
                                @error('telephone')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="nationalite">Nationalité</label>
                                <input type="text" name="nationalite" id="nationalite"
                                    class="form-control @error('nationalite') is-invalid @enderror"
                                    value="{{ old('nationalite', $etudiant->nationalite) }}" placeholder="ex: Béninoise">
                                @error('nationalite')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group span-2">
                                <label for="residence_actuelle">Résidence actuelle</label>
                                <input type="text" name="residence_actuelle" id="residence_actuelle"
                                    class="form-control @error('residence_actuelle') is-invalid @enderror"
                                    value="{{ old('residence_actuelle', $etudiant->residence_actuelle) }}"
                                    placeholder="Quartier, Ville">
                                @error('residence_actuelle')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Photo --}}
                            <div class="form-group span-2">
                                <label>Photo de profil</label>
                                <div class="file-upload">
                                    <input type="file" name="photo" id="photo" accept=".jpg,.jpeg,.png"
                                        onchange="updateFileName(this, 'photo-name')">
                                    <label for="photo" class="file-upload-label">
                                        <i class="bi bi-camera"></i>
                                        <span id="photo-name">Changer ma photo (JPG, PNG — max 2 Mo)</span>
                                    </label>
                                </div>
                                @error('photo')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                    {{-- Actions --}}
                    <div class="form-actions">
                        <a href="{{ route('etudiants.dashboard') }}" class="btn-cancel">
                            <i class="bi bi-x-lg"></i> Annuler
                        </a>
                        <button type="submit" class="btn-submit">
                            <i class="bi bi-check-lg"></i> Enregistrer les modifications
                        </button>
                    </div>

                </form>
            </div>

        </div>

    </div>
@endsection
