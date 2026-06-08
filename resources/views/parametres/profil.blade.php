@extends('layouts.app')

@section('title', 'Paramètres — Mon profil')

@push('styles')
    <link href="{{ asset('assets/css/notes.css') }}" rel="stylesheet">
   <link rel="stylesheet" href="{{ asset('assets/css/profil.css')}}">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <div>
            <h1><i class="fa fa-cog me-2" style="color:#6366f1"></i>Paramètres</h1>
            <p>Gérez votre profil et votre mot de passe</p>
        </div>
    </div>

    {{-- Alertes --}}
    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
    @endif

    @php
        $role      = $user->role;
        $profil    = match($role) {
            'etudiant'   => $user->etudiant,
            'enseignant' => $user->enseignant,
            'personnel'  => $user->personnel,
            default      => null,
        };
        $photoUrl  = $profil?->photo_url ?? null;
        $initiales = strtoupper(substr($profil->prenom ?? $user->prenom ?? '?', 0, 1))
                   . strtoupper(substr($profil->nom    ?? $user->nom    ?? '', 0, 1));
    @endphp

    {{-- ── INFORMATIONS PERSONNELLES ── --}}
    <form action="{{ route('parametres.profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="param-section">
            <div class="param-section-title">
                <i class="bi bi-person-circle" style="color:#6366f1"></i>
                Informations personnelles
            </div>

            {{-- Avatar --}}
            <div class="avatar-wrapper">
                @if($photoUrl)
                    <img src="{{ $photoUrl }}" alt="Photo" class="avatar-large">
                @else
                    <div class="avatar-initiales">{{ $initiales }}</div>
                @endif
                <div>
                    <div style="color:#e2e8f0;font-weight:600;font-size:1rem">
                        {{ $profil->prenom ?? $user->prenom ?? '' }}
                        {{ $profil->nom ?? $user->nom ?? '' }}
                    </div>
                    <div style="color:#64748b;font-size:0.85rem">{{ $user->roleLabel }}</div>
                    <div style="color:#64748b;font-size:0.82rem;margin-top:2px">{{ $user->email }}</div>
                </div>
            </div>

            <div class="param-grid">
                <div class="param-group">
                    <label>Nom <span style="color:#f87171">*</span></label>
                    <input type="text" name="nom"
                        value="{{ old('nom', $profil->nom ?? $user->nom ?? '') }}"
                        required>
                    @error('nom')<small style="color:#f87171">{{ $message }}</small>@enderror
                </div>
                <div class="param-group">
                    <label>Prénom <span style="color:#f87171">*</span></label>
                    <input type="text" name="prenom"
                        value="{{ old('prenom', $profil->prenom ?? $user->prenom ?? '') }}"
                        required>
                    @error('prenom')<small style="color:#f87171">{{ $message }}</small>@enderror
                </div>
                <div class="param-group">
                    <label>Email</label>
                    <input type="email" value="{{ $user->email }}" disabled>
                    <small style="color:#475569">L'email ne peut pas être modifié ici</small>
                </div>
                <div class="param-group">
                    <label>Téléphone</label>
                    <input type="text" name="telephone"
                        value="{{ old('telephone', $profil->telephone ?? '') }}"
                        placeholder="+229 XX XX XX XX">
                </div>

                
                {{-- Champs spécifiques enseignant --}}
                @if($role === 'enseignant' && $profil)
                <div class="param-group">
                    <label>Grade</label>
                    <input type="text" value="{{ $profil->grade_enseignant ?? '—' }}" disabled>
                </div>
                @endif

                {{-- Champs spécifiques personnel --}}
                @if($role === 'personnel' && $profil)
                <div class="param-group">
                    <label>Poste</label>
                    <input type="text" value="{{ $profil->poste ?? '—' }}" disabled>
                </div>
                <div class="param-group">
                    <label>Service</label>
                    <input type="text" value="{{ $profil->service ?? '—' }}" disabled>
                </div>
                @endif

                {{-- Photo --}}
                <div class="param-group">
                    <label>Photo de profil</label>
                    <input type="file" name="photo" accept="image/*">
                    <small style="color:#475569">PNG, JPG — max 2 Mo</small>
                    @error('photo')<small style="color:#f87171">{{ $message }}</small>@enderror
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;margin-top:24px">
                <button type="submit" class="btn-submit" style="padding:10px 28px">
                    <i class="bi bi-floppy"></i> Enregistrer le profil
                </button>
            </div>
        </div>
    </form>

    {{-- ── MOT DE PASSE ── --}}
    <form action="{{ route('parametres.mot-de-passe.update') }}" method="POST">
        @csrf

        <div class="param-section">
            <div class="param-section-title">
                <i class="bi bi-shield-lock" style="color:#6366f1"></i>
                Changer le mot de passe
            </div>

            <div class="param-grid">
                <div class="param-group">
                    <label>Mot de passe actuel <span style="color:#f87171">*</span></label>
                    <div class="password-toggle">
                        <input type="password" name="current_password"
                            id="current_password" autocomplete="current-password">
                        <button type="button" onclick="togglePwd('current_password', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <small style="color:#f87171">{{ $message }}</small>
                    @enderror
                </div>
                <div class="param-group">
                    <label>Nouveau mot de passe <span style="color:#f87171">*</span></label>
                    <div class="password-toggle">
                        <input type="password" name="password"
                            id="new_password" autocomplete="new-password">
                        <button type="button" onclick="togglePwd('new_password', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <small style="color:#f87171">{{ $message }}</small>
                    @enderror
                </div>
                <div class="param-group">
                    <label>Confirmer le mot de passe <span style="color:#f87171">*</span></label>
                    <div class="password-toggle">
                        <input type="password" name="password_confirmation"
                            id="confirm_password" autocomplete="new-password">
                        <button type="button" onclick="togglePwd('confirm_password', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;margin-top:24px">
                <button type="submit" class="btn-submit"
                    style="padding:10px 28px;background:rgba(16,185,129,0.15);
                           color:#34d399;border:1px solid rgba(16,185,129,0.3)">
                    <i class="bi bi-shield-check"></i> Mettre à jour le mot de passe
                </button>
            </div>
        </div>
    </form>

</div>
@endsection

@push('scripts')
<script>
function togglePwd(id, btn) {
    const input = document.getElementById(id);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>