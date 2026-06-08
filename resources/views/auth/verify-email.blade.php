@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-6 mx-auto mt-5">

            <div class="card shadow-sm">
                <div class="card-body p-5 text-center">

                    {{-- Icône --}}
                    <div class="mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="#0d6efd" viewBox="0 0 16 16">
                            <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2zm13 2.383-4.708 2.825L15 11.105V5.383zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741zM1 11.105l4.708-2.897L1 5.383v5.722z"/>
                        </svg>
                    </div>

                    <h2 class="fw-bold mb-3">Vérifiez votre email</h2>

                    <p class="text-muted mb-4">
                        Merci de vous être inscrit ! Avant de commencer, 
                        veuillez vérifier votre adresse email en cliquant sur 
                        le lien que nous venons de vous envoyer.
                    </p>

                    {{-- Message de succès --}}
                    @if (session('status') == 'verification-link-sent')
                        <div class="alert alert-success mb-4">
                            Un nouveau lien de vérification a été envoyé à votre adresse email.
                        </div>
                    @endif

                    {{-- Renvoyer l'email --}}
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            Renvoyer l'email de vérification
                        </button>
                    </form>

                    {{-- Déconnexion --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary w-100">
                            Se déconnecter
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection