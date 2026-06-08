@extends('layouts.app')

@section('title', 'Nouvel utilisateur')

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <a href="{{ route('users.index') }}" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1><i class="bi bi-person-plus-fill me-2" style="color:#6366f1"></i>Nouvel utilisateur</h1>
            <p>Création d'un compte admin, personnel ou enseignant</p>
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

    <div class="form-card">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            {{-- Section 1 : Identité --}}
            <div class="form-section">
                <div class="section-title">
                    <i class="fa fa-user"></i> Identité
                </div>
                <div class="form-grid">

                    <div class="form-group">
                        <label>Prénom <span class="required">*</span></label>
                        <input type="text" name="prenom"
                               class="form-control @error('prenom') is-invalid @enderror"
                               value="{{ old('prenom') }}" placeholder="ex: Koffi">
                        @error('prenom')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nom <span class="required">*</span></label>
                        <input type="text" name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}" placeholder="ex: MENSAH">
                        @error('nom')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Sexe <span class="required">*</span></label>
                        <select name="sexe" class="form-select @error('sexe') is-invalid @enderror">
                            <option value="">— Choisir —</option>
                            <option value="M" {{ old('sexe') === 'M' ? 'selected' : '' }}>Masculin</option>
                            <option value="F" {{ old('sexe') === 'F' ? 'selected' : '' }}>Féminin</option>
                        </select>
                        @error('sexe')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="text" name="telephone"
                               class="form-control @error('telephone') is-invalid @enderror"
                               value="{{ old('telephone') }}" placeholder="ex: +229 97 00 00 00">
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
                               value="{{ old('email') }}" placeholder="ex: koffi@email.com">
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Mot de passe <span class="required">*</span></label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Min. 8 caractères">
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group span-2">
                        <label>Rôle <span class="required">*</span></label>
                        <select name="role" id="role"
                                class="form-select @error('role') is-invalid @enderror"
                                onchange="toggleChamps()">
                            <option value="">— Choisir un rôle —</option>
                            <option value="admin"      {{ old('role') === 'admin'      ? 'selected' : '' }}>Admin</option>
                            <option value="personnel"  {{ old('role') === 'personnel'  ? 'selected' : '' }}>Personnel</option>
                            <option value="enseignant" {{ old('role') === 'enseignant' ? 'selected' : '' }}>Enseignant</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Champs Enseignant --}}
            <div class="form-section" id="section-enseignant" style="display:none">
                <div class="section-title">
                    <i class="bi bi-mortarboard-fill"></i> Informations enseignant
                </div>
                <div class="form-grid">
                    <div class="form-group span-2">
                        <label>Grade <span class="required">*</span></label>
                        <select name="grade_enseignant"
                                class="form-select @error('grade_enseignant') is-invalid @enderror">
                            <option value="">— Choisir un grade —</option>
                            <option value="Assistant"  {{ old('grade_enseignant') === 'Assistant'  ? 'selected' : '' }}>Assistant</option>
                            <option value="Docteur"    {{ old('grade_enseignant') === 'Docteur'    ? 'selected' : '' }}>Docteur</option>
                            <option value="Professeur" {{ old('grade_enseignant') === 'Professeur' ? 'selected' : '' }}>Professeur</option>
                        </select>
                        @error('grade_enseignant')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Champs Personnel --}}
            <div class="form-section" id="section-personnel" style="display:none">
                <div class="section-title">
                    <i class="bi bi-briefcase-fill"></i> Informations personnel
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Poste <span class="required">*</span></label>
                        <input type="text" name="poste"
                               class="form-control @error('poste') is-invalid @enderror"
                               value="{{ old('poste') }}" placeholder="ex: Secrétaire">
                        @error('poste')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Service <span class="required">*</span></label>
                        <input type="text" name="service"
                               class="form-control @error('service') is-invalid @enderror"
                               value="{{ old('service') }}" placeholder="ex: Scolarité">
                        @error('service')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="form-actions">
                <a href="{{ route('users.index') }}" class="btn-cancel">
                    <i class="bi bi-x-lg"></i> Annuler
                </a>
                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-lg"></i> Créer l'utilisateur
                </button>
            </div>

        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
function toggleChamps() {
    const role             = document.getElementById('role').value;
    const sectionEnseignant = document.getElementById('section-enseignant');
    const sectionPersonnel  = document.getElementById('section-personnel');

    // Masquer tout d'abord
    sectionEnseignant.style.display = 'none';
    sectionPersonnel.style.display  = 'none';

    // Afficher selon le rôle
    if (role === 'enseignant') {
        sectionEnseignant.style.display = 'block';
    } else if (role === 'personnel') {
        sectionPersonnel.style.display = 'block';
    }
}

// Au chargement — si old('role') existe (après erreur de validation)
document.addEventListener('DOMContentLoaded', function () {
    const role = document.getElementById('role').value;
    if (role) toggleChamps();
});
</script>
@endpush