@extends('layouts.app')

@section('title', 'Demande d\'inscription')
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
            <h1><i class="fa fa-clipboard-list me-2" style="color:#6366f1"></i>Demande d'inscription</h1>
            <p>Remplissez le formulaire pour soumettre votre demande</p>
        </div>
    </div>

    {{-- Bannière info --}}
    <div class="info-banner">
        <i class="bi bi-info-circle-fill"></i>
        <p>
            <strong>Comment ça marche ?</strong><br>
            Votre demande sera traitée par l'administration.
            Vous serez notifié une fois la décision prise. Une seule demande par année académique est autorisée.
        </p>
    </div>

    {{-- Erreurs globales --}}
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
        {{-- ✅ UN SEUL form --}}
        <form action="{{ route('inscriptions.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Section 1 : Informations personnelles --}}
            <div class="form-section">
                <div class="section-title"><i class="fa fa-user"></i> Informations personnelles</div>
                <div class="form-grid">

                    <div class="form-group">
                        <label for="nom">Nom <span class="required">*</span></label>
                        <input type="text" name="nom" id="nom"
                            class="form-control @error('nom') is-invalid @enderror"
                            value="{{ old('nom', auth()->user()->etudiant?->nom) }}"
                            placeholder="Votre nom de famille">
                        @error('nom')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="prenom">Prénom <span class="required">*</span></label>
                        <input type="text" name="prenom" id="prenom"
                            class="form-control @error('prenom') is-invalid @enderror"
                            value="{{ old('prenom', auth()->user()->etudiant?->prenom) }}"
                            placeholder="Votre prénom">
                        @error('prenom')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="date_naissance">Date de naissance <span class="required">*</span></label>
                        <input type="date" name="date_naissance" id="date_naissance"
                            class="form-control @error('date_naissance') is-invalid @enderror"
                            value="{{ old('date_naissance', auth()->user()->etudiant?->date_naissance?->format('Y-m-d')) }}">
                        @error('date_naissance')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="lieu_naissance">Lieu de naissance</label>
                        <input type="text" name="lieu_naissance" id="lieu_naissance"
                            class="form-control @error('lieu_naissance') is-invalid @enderror"
                            value="{{ old('lieu_naissance', auth()->user()->etudiant?->lieu_naissance) }}"
                            placeholder="Ville, Pays">
                        @error('lieu_naissance')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="telephone">Téléphone</label>
                        <input type="text" name="telephone" id="telephone"
                            class="form-control @error('telephone') is-invalid @enderror"
                            value="{{ old('telephone', auth()->user()->etudiant?->telephone) }}"
                            placeholder="+229 XX XX XX XX">
                        @error('telephone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Sexe <span class="required">*</span></label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="sexe" value="M"
                                    {{ old('sexe', auth()->user()->etudiant?->sexe) === 'M' ? 'checked' : '' }}>
                                <span><i class="bi bi-gender-male me-1"></i> Masculin</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="sexe" value="F"
                                    {{ old('sexe', auth()->user()->etudiant?->sexe) === 'F' ? 'checked' : '' }}>
                                <span><i class="bi bi-gender-female me-1"></i> Féminin</span>
                            </label>
                        </div>
                        @error('sexe')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group span-2">
                        <label for="residence_actuelle">Résidence actuelle</label>
                        <input type="text" name="residence_actuelle" id="residence_actuelle"
                            class="form-control @error('residence_actuelle') is-invalid @enderror"
                            value="{{ old('residence_actuelle', auth()->user()->etudiant?->residence_actuelle) }}"
                            placeholder="Quartier, Ville">
                        @error('residence_actuelle')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- ✅ Acte de naissance dans le bon form --}}
                    <div class="form-group span-2">
                        <label for="acte_naissance">
                            Acte de naissance <span class="required">*</span>
                            <small style="color:#475569;font-weight:400">(PDF, JPG ou PNG — max 2 Mo)</small>
                        </label>
                        <div class="file-upload @error('acte_naissance') is-invalid @enderror">
                            <input type="file" name="acte_naissance" id="acte_naissance"
                                accept=".pdf,.jpg,.jpeg,.png"
                                onchange="updateFileName(this, 'file-name')">
                            <label for="acte_naissance" class="file-upload-label">
                                <i class="bi bi-cloud-upload"></i>
                                <span id="file-name">Choisir un fichier...</span>
                            </label>
                        </div>
                        @error('acte_naissance')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Section 2 : Choix académique --}}
            <div class="form-section">
                <div class="section-title"><i class="fa fa-book-open"></i> Choix académique</div>
                <div class="form-grid">

                    {{-- Entité --}}
                    <div class="form-group span-2">
                        <label for="entite_id">Entité <span class="required">*</span></label>
                        <select name="entite_id" id="entite_id" class="form-select">
                            <option value="">— Sélectionner une entité —</option>
                            @foreach($entites as $entite)
                                <option value="{{ $entite->id }}"
                                    {{ old('entite_id') == $entite->id ? 'selected' : '' }}>
                                    {{ $entite->nom }} ({{ $entite->sigle }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filière --}}
                    <div class="form-group">
                        <label for="filiere_id">Filière souhaitée <span class="required">*</span></label>
                        <select name="filiere_id" id="filiere_id"
                            class="form-select @error('filiere_id') is-invalid @enderror" disabled>
                            <option value="">— Choisir d'abord une entité —</option>
                        </select>
                        @error('filiere_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- ✅ Niveau désactivé jusqu'à filière choisie --}}
                    <div class="form-group">
                        <label for="niveau">Niveau d'entrée <span class="required">*</span></label>
                        <select name="niveau" id="niveau"
                            class="form-select @error('niveau') is-invalid @enderror" disabled>
                            <option value="">— Choisir d'abord une filière —</option>
                        </select>
                        @error('niveau')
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
                    <i class="bi bi-send"></i> Soumettre ma demande
                </button>
            </div>

        </form>
    </div>

</div>
@endsection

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