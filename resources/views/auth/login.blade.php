@extends('layouts.app')

@push('styles')
    <link href="{{ asset('assets/css/notes.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/profil.css') }}">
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

                <h1 class="text-center  mb-5 mt-5">Connectez-vous pour accéder à votre espace personnel.</h1>
                <form method="POST" action="{{ route('login') }}">
                    @csrf {{-- Contre les attaques CSRF --}}
                    @error('email')
                        <div class="alert alert-danger text-center" role="alert">
                            {{ $message }}
                        </div>
                    @enderror

                    @error('password')
                        <div class="alert alert-danger text-center" role="alert">
                            {{ $message }}
                        </div>
                    @enderror

                    <label for="email">Email</label>
                    <input type="email" class="form-control mb-3 @error('email') is-invalid @enderror" id="email"
                        name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                    <label for="password" class="mt-3">Mot de passe</label>
                    <div class="password-toggle">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                            name="password" required autocomplete="current-password">
                        <button type="button" onclick="togglePwd('password', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember">

                                <label class="form-check-label" for="remember">
                                    Se souvenir de moi
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 text-end mt-4">
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="forgot-link">Mot de passe oublié ?</a>
                            @endif
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3">Se connecter</button>
                    @if (Route::has('register'))
                        <div class="text-center mt-5" style="font-size:0.9rem; color:#94a3b8;">
                            Pas encore de compte ?
                            <a href="{{ route('register') }}" style="color:#6366f1; font-weight:600; text-decoration:none;">
                                Créer un compte
                            </a>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
@endsection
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
