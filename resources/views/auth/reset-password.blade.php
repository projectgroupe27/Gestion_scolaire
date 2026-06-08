@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-5 mx-auto mt-5">

            <div class="card shadow-sm">
                <div class="card-body p-5">

                    {{-- Icône --}}
                    <div class="text-center mb-4">
                        <h2 class="fw-bold mt-3">Réinitialiser le mot de passe</h2>
                        <p class="text-muted">
                            Choisissez un nouveau mot de passe pour votre compte.
                        </p>
                    </div>

                    {{-- Erreurs globales --}}
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Formulaire --}}
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        {{-- Token caché — obligatoire pour Fortify --}}
                        <input type="hidden" name="token" value="{{ $token }}">

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse email</label>
                            <input
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                value="{{ old('email', request('email')) }}"
                                required
                                autofocus
                            >
                            @error('email')
                                <small class="text-danger fw-bold">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Nouveau mot de passe --}}
                        <div class="mb-3">
                            <label for="password" class="form-label">Nouveau mot de passe</label>
                            <input
                                type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                id="password"
                                name="password"
                                required
                            >
                            @error('password')
                                <small class="text-danger fw-bold">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Confirmation --}}
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">
                                Confirmer le mot de passe
                            </label>
                            <input
                                type="password"
                                class="form-control"
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                            >
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                Réinitialiser le mot de passe
                            </button>
                        </div>

                    </form>

                    {{-- Retour login --}}
                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}" class="text-muted text-decoration-none">
                            ← Retour à la connexion
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection