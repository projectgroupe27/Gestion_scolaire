@extends('layouts.app')

@push('styles')
    <link href="{{ asset('assets/css/notes.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/profil.css') }}">
    <style>
        .input-wrapper {
    position: relative;
}

.input-wrapper input {
    padding-right: 45px; /* espace pour l'icône */
}

.toggle-btn {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    cursor: pointer;
    color: #64748b;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
}
    </style>
@endpush
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-6 mx-auto">
                 {{-- Logo / Nom établissement --}}
                <div style="text-align:center; margin-bottom:32px; margin-top:40px;">
                    <a href="{{ url('/') }}"
                        style="text-decoration:none; display:inline-flex; align-items:center; gap:10px;">
                        <div
                            style="
            width: 42px; height: 42px;
            background-color: #F59E0B;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 14px rgba(245,158,11,0.4);">
                            <i class="bi bi-mortarboard-fill" style="color: white; font-size: 20px;"></i>
                        </div>
                        <span
                            style="
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            letter-spacing: -0.5px;">
                            Etu<span style="color: #F59E0B;">Gestion</span>
                        </span>
                    </a>
                </div>
                <h1 class="text-center  mb-3 mt-5">
                    Inscrivez-vous pour accéder à votre espace personnel.
                </h1>

                {{--  Erreur globale --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="row g-3">
                    @csrf

                    {{--  Role caché --}}
                    <input type="hidden" name="role" value="etudiant">

                    {{-- Nom --}}
                    <div class="col-md-6">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom"
                            name="nom" value="{{ old('nom') }}" required autocomplete="nom" autofocus>
                        @error('nom')
                            <small class="text-danger fw-bold">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Prénom --}}
                    <div class="col-md-6">
                        <label for="prenom" class="form-label">Prénom</label>
                        <input type="text" class="form-control @error('prenom') is-invalid @enderror" id="prenom"
                            name="prenom" value="{{ old('prenom') }}" required autocomplete="prenom" autofocus>
                        @error('prenom')
                            <small class="text-danger fw-bold">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="col-md-12">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            name="email" value="{{ old('email') }}" required autocomplete="off" autofocus>
                        @error('email')
                            <small class="text-danger fw-bold">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Mot de passe --}}
                    <div class="col-md-6 password-toggle">
                        <label for="password" class="form-label">Mot de passe</label>
                            <div class="input-wrapper">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                            name="password" required autocomplete="new-password">

                        <button type="button" onclick="togglePwd('password', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                            </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Confirmation --}}
                    <div class="col-md-6 password-toggle">
                        <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                            <div class="input-wrapper">
                        <input type="password_confirmation" class="form-control" id="password_confirmation" name="password_confirmation"
                            required>

                        <button type="button" onclick="togglePwd('password_confirmation', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                            </div>
                    </div>

                    {{-- CGU --}}
                    <div class="col-md-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="agreeterms" required>
                            <label class="form-check-label" for="agreeterms">
                                J'accepte les
                                <a href="{{ route('terms')}}">
                                    conditions générales d'utilisation.
                                </a>
                            </label>
                        </div>
                    </div>

                    {{-- Bouton --}}
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" type="submit">
                            Créer mon compte
                        </button>
                    </div>
                    @if (Route::has('register'))
                        <div class="text-center mt-5" style="font-size:0.9rem; color:#94a3b8;">
                            Déjà un compte ?
                            <a href="{{ route('login') }}" style="color:#6366f1; font-weight:600; text-decoration:none;">
                                Connectez-vous
                            </a>
                        </div>
                    @endif

                </form>
            </div>
        </div>
    </div>
    @push('scripts')
<script>
    function togglePwd(id, btn) {
    const input = document.getElementById(id);

    if (!input) return;

    if (input.type === "password") {
        input.type = "text";
        btn.innerHTML = '<i class="bi bi-eye-slash"></i>';
    } else {
        input.type = "password";
        btn.innerHTML = '<i class="bi bi-eye"></i>';
    }
}
</script>
@endpush
@endsection
