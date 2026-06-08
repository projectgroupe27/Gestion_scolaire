@extends('layouts.app')

@section('title', 'Nouvelle inscription')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="page-wrapper">

        {{-- En-tête --}}
        <div class="page-header">
            <a href="{{ route('inscriptions.index') }}" class="back-btn">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1><i class="fa fa-clipboard-list me-2" style="color:#6366f1"></i>Nouvelle inscription</h1>
                <p>Enregistrement administratif d'une inscription étudiant</p>
            </div>
        </div>

        {{-- Erreurs globales --}}
        @if ($errors->any())
            <div class="alert-error">
                <i class="bi bi-exclamation-circle-fill mt-1"></i>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-card">
            <form action="{{ route('inscriptions.store') }}" method="POST">
                @csrf

                {{-- Section 1 : Étudiant --}}
                <div class="form-section">
                    <div class="section-title"><i class="fa fa-user-graduate"></i> Étudiant</div>
                    <div class="form-grid full">
                        <div class="form-group">
                            <label for="etudiant_id">Étudiant <span class="required">*</span></label>
                            <select name="etudiant_id" id="etudiant_id"
                                class="form-select @error('etudiant_id') is-invalid @enderror">
                                <option value="">— Sélectionner un étudiant —</option>
                                @foreach ($etudiants as $etudiant)
                                    <option value="{{ $etudiant->id }}"
                                        {{ old('etudiant_id') == $etudiant->id ? 'selected' : '' }}>
                                        {{ $etudiant->nom }} {{ $etudiant->prenom }}
                                        @if ($etudiant->matricule)
                                            — {{ $etudiant->matricule }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('etudiant_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 2 : Scolarité --}}
                <div class="form-section">
                    <div class="section-title"><i class="fa fa-book-open"></i> Scolarité</div>
                    <div class="form-grid">

                        {{-- Entité --}}
                        <div class="form-group span-2">
                            <label for="entite_id">Entité <span class="required">*</span></label>
                            <select name="entite_id" id="entite_id" class="form-select">
                                <option value="">— Sélectionner une entité —</option>
                                @foreach ($entites as $entite)
                                    <option value="{{ $entite->id }}"
                                        {{ old('entite_id') == $entite->id ? 'selected' : '' }}>
                                        {{ $entite->nom }} ({{ $entite->sigle }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filière --}}
                        <div class="form-group">
                            <label for="filiere_id">Filière <span class="required">*</span></label>
                            <select name="filiere_id" id="filiere_id"
                                class="form-select @error('filiere_id') is-invalid @enderror" disabled>
                                <option value="">— Choisir d'abord une entité —</option>
                            </select>
                            @error('filiere_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Niveau --}}
                        <div class="form-group">
                            <label for="niveau">Niveau <span class="required">*</span></label>
                            <select name="niveau" id="niveau" class="form-select @error('niveau') is-invalid @enderror">
                                <option value="">— Choisir un niveau —</option>
                                @foreach (['L1', 'L2', 'L3', 'M1', 'M2'] as $niv)
                                    <option value="{{ $niv }}" {{ old('niveau') === $niv ? 'selected' : '' }}>
                                        {{ $niv }}
                                    </option>
                                @endforeach
                            </select>
                            @error('niveau')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Année académique --}}
                        <div class="form-group">
                            <label for="annee_academique">Année académique <span class="required">*</span></label>
                            <input type="text" name="annee_academique" id="annee_academique"
                                class="form-control @error('annee_academique') is-invalid @enderror"
                                value="{{ old('annee_academique', $anneeEnCours ?? '') }}" placeholder="ex: 2025-2026">
                            @error('annee_academique')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Statut --}}
                        <div class="form-group">
                            <label for="statut">Statut <span class="required">*</span></label>
                            <select name="statut" id="statut" class="form-select @error('statut') is-invalid @enderror">
                                <option value="en_attente"
                                    {{ old('statut', 'en_attente') === 'en_attente' ? 'selected' : '' }}>
                                    En attente
                                </option>
                                <option value="valide" {{ old('statut') === 'valide' ? 'selected' : '' }}>
                                    Validée
                                </option>
                                <option value="rejete" {{ old('statut') === 'rejete' ? 'selected' : '' }}>
                                    Rejetée
                                </option>
                            </select>
                            @error('statut')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Actions --}}
                <div class="form-actions">
                    <a href="{{ route('inscriptions.index') }}" class="btn-cancel">
                        <i class="bi bi-x-lg"></i> Annuler
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-check-lg"></i> Enregistrer l'inscription
                    </button>
                </div>

            </form>
        </div>

    </div>

    @push('scripts')
        <script>
           // ── Entité → charger les filières ──
document.getElementById('entite_id').addEventListener('change', function () {
    const entiteId     = this.value;
    const filiereSelect = document.getElementById('filiere_id');
    const niveauSelect  = document.getElementById('niveau');

    // Réinitialiser filière et niveau
    filiereSelect.innerHTML = '<option value="">— Chargement... —</option>';
    filiereSelect.disabled  = true;
    niveauSelect.innerHTML  = '<option value="">— Choisir d\'abord une filière —</option>';
    niveauSelect.disabled   = true;

    if (!entiteId) {
        filiereSelect.innerHTML = '<option value="">— Choisir d\'abord une entité —</option>';
        return;
    }

    fetch(`/api/entites/${entiteId}/filieres`)
        .then(res => res.json())
        .then(filieres => {
            filiereSelect.innerHTML = '<option value="">— Sélectionner une filière —</option>';
            filieres.forEach(f => {
                //  data-type contient 'licence' ou 'master'
                filiereSelect.innerHTML +=
                    `<option value="${f.id}" data-type="${f.type}">${f.nom}</option>`;
            });
            filiereSelect.disabled = false;
        })
        .catch(() => {
            filiereSelect.innerHTML = '<option value="">Erreur de chargement</option>';
        });
});

// ── Filière → filtrer les niveaux selon le type ──
document.getElementById('filiere_id').addEventListener('change', function () {
    const selected     = this.options[this.selectedIndex];
    const type         = selected.getAttribute('data-type'); // 'licence' ou 'master'
    const niveauSelect = document.getElementById('niveau');

    niveauSelect.innerHTML = '<option value="">— Choisir un niveau —</option>';
    niveauSelect.disabled  = true;

    if (!type) return;

    const niveaux = type === 'master'
        ? ['M1', 'M2']
        : ['L1', 'L2', 'L3'];

    niveaux.forEach(n => {
        niveauSelect.innerHTML += `<option value="${n}">${n}</option>`;
    });

    niveauSelect.disabled = false;
});

// ── Afficher le nom du fichier sélectionné ──
function updateFileName(input, spanId) {
    const span = document.getElementById(spanId);
    if (input.files && input.files[0]) {
        span.textContent = input.files[0].name;
    } else {
        span.textContent = 'Choisir un fichier...';
    }
}
        </script>
    @endpush
@endsection
