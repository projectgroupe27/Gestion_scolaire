@extends('layouts.app')

@section('title', 'Modifier — ' . $etudiant->prenom . ' ' . $etudiant->nom)

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <a href="{{ route('etudiants.show', $etudiant) }}" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1><i class="bi bi-pencil me-2" style="color:#6366f1"></i>Modifier le profil</h1>
            <p>{{ $etudiant->prenom }} {{ $etudiant->nom }} — {{ $etudiant->matricule }}</p>
        </div>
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

    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif

    <div class="form-card">
        <form action="{{ route('etudiants.update', $etudiant) }}" method="POST" enctype="multipart/form-data">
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
                        <input type="text" name="prenom"
                               class="form-control @error('prenom') is-invalid @enderror"
                               value="{{ old('prenom', $etudiant->prenom) }}">
                        @error('prenom')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nom <span class="required">*</span></label>
                        <input type="text" name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom', $etudiant->nom) }}">
                        @error('nom')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Sexe <span class="required">*</span></label>
                        <select name="sexe" class="form-select @error('sexe') is-invalid @enderror">
                            <option value="M" {{ old('sexe', $etudiant->sexe) === 'M' ? 'selected' : '' }}>Masculin</option>
                            <option value="F" {{ old('sexe', $etudiant->sexe) === 'F' ? 'selected' : '' }}>Féminin</option>
                        </select>
                        @error('sexe')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Date de naissance</label>
                        <input type="date" name="date_naissance"
                               class="form-control @error('date_naissance') is-invalid @enderror"
                               value="{{ old('date_naissance', $etudiant->date_naissance?->format('Y-m-d')) }}">
                        @error('date_naissance')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Lieu de naissance</label>
                        <input type="text" name="lieu_naissance"
                               class="form-control @error('lieu_naissance') is-invalid @enderror"
                               value="{{ old('lieu_naissance', $etudiant->lieu_naissance) }}">
                        @error('lieu_naissance')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nationalité</label>
                        <input type="text" name="nationalite"
                               class="form-control @error('nationalite') is-invalid @enderror"
                               value="{{ old('nationalite', $etudiant->nationalite) }}">
                        @error('nationalite')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Section 2 : Contact --}}
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-telephone"></i> Contact
                </div>
                <div class="form-grid">

                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="text" name="telephone"
                               class="form-control @error('telephone') is-invalid @enderror"
                               value="{{ old('telephone', $etudiant->telephone) }}">
                        @error('telephone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group span-2">
                        <label>Résidence actuelle</label>
                        <input type="text" name="residence_actuelle"
                               class="form-control @error('residence_actuelle') is-invalid @enderror"
                               value="{{ old('residence_actuelle', $etudiant->residence_actuelle) }}">
                        @error('residence_actuelle')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Section 3 : Photo --}}
            <div class="form-section">
                <div class="section-title">
                    <i class="bi bi-image"></i> Photo de profil
                </div>
                <div class="form-grid">
                    <div class="form-group span-2">

                        {{-- Photo actuelle --}}
                        <div style="display:flex;align-items:center;gap:16px;margin-bottom:12px">
                            <div style="width:70px;height:70px;border-radius:50%;
                                        background:linear-gradient(135deg,#6366f1,#818cf8);
                                        display:flex;align-items:center;justify-content:center;
                                        font-size:1.5rem;font-weight:700;color:#fff">
                                {{ strtoupper(substr($etudiant->prenom, 0, 1)) }}{{ strtoupper(substr($etudiant->nom, 0, 1)) }}
                            </div>
                            <div>
                                <div style="color:#94a3b8;font-size:0.82rem">Photo actuelle</div>
                                <div style="color:#e2e8f0;font-size:0.85rem">
                                    {{ $etudiant->photo && $etudiant->photo !== 'default.jpg' ? $etudiant->photo : 'Avatar par défaut' }}
                                </div>
                            </div>
                        </div>

                        <label>Nouvelle photo</label>
                        <input type="file" name="photo" accept="image/jpg,image/jpeg,image/png"
                               class="form-control @error('photo') is-invalid @enderror"
                               onchange="previewPhoto(this)">
                        @error('photo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div id="photo-preview" style="margin-top:12px;display:none">
                            <img id="preview-img" src="" alt="Aperçu"
                                 style="width:70px;height:70px;border-radius:50%;object-fit:cover;
                                        border:2px solid rgba(99,102,241,0.4)">
                        </div>

                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="form-actions">
                <a href="{{ route('etudiants.show', $etudiant) }}" class="btn-cancel">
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

@push('scripts')
<script>
function previewPhoto(input) {
    const preview = document.getElementById('photo-preview');
    const img     = document.getElementById('preview-img');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            img.src               = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush