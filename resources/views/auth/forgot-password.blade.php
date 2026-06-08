@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-5 mx-auto d-flex align-items-center" style="min-height:100vh;">

            <div class="card shadow-sm">
                <div class="card-body p-5">

                    {{-- Icône --}}
                    <div class="text-center mb-4">
                    
                        <h2 class="fw-bold mt-3">Mot de passe oublié ?</h2>
                        <p class="text-muted">
                            Entrez votre email et nous vous enverrons 
                            un lien pour réinitialiser votre mot de passe.
                        </p>
                    </div>

                    {{-- Message de succès --}}
                    @if (session('status'))
                        <div class="alert alert-success text-center mb-4">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{-- Formulaire --}}
                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse email</label>
                            <input
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="exemple@email.com"
                                required
                                autofocus
                            >
                            @error('email')
                                <small class="text-danger fw-bold">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary">
                                Envoyer le lien de réinitialisation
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