{{-- resources/views/auth/password-confirmation.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-5 mx-auto mt-5">

            <div class="card shadow-sm">
                <div class="card-body p-5">

                    {{-- Icône --}}
                    <div class="text-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="#0d6efd" viewBox="0 0 16 16">
                            <path d="M8 1a4.5 4.5 0 0 0-4.5 4.5V7h-.527C2.435 7 2 7.435 2 7.973v6.54C2 15.565 2.435 16 2.973 16h10.054c.538 0 .973-.435.973-.973v-6.54C14 7.435 13.565 7 13.027 7h-.527V5.5A4.5 4.5 0 0 0 8 1zm3.5 6V5.5a3.5 3.5 0 1 0-7 0V7h7z"/>
                        </svg>
                        <h2 class="fw-bold mt-3">Confirmez votre mot de passe</h2>
                        <p class="text-muted">
                            Cette zone est protégée. Veuillez confirmer 
                            votre mot de passe avant de continuer.
                        </p>
                    </div>

                    {{-- Erreurs --}}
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
                    <form method="POST" action="{{ route('password.confirm') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input
                                type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                id="password"
                                name="password"
                                required
                                autofocus
                            >
                            @error('password')
                                <small class="text-danger fw-bold">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                Confirmer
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