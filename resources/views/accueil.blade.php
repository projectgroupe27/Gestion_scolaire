@extends('layouts.public')
@section('title', 'Accueil')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/accueil.css') }}">
@endpush

@section('content')
    <section class="hero-slider">
        <div class="slide active"></div>
        <div class="slide"></div>
        <div class="slide"></div>
        <div class="slide"></div>
        <div class="overlay"></div>

        <div class="hero-content">
            <h1 class="fw-bold">Bienvenue sur EtuGestion</h1>
            <p class="lead">
                Plateforme de gestion des inscriptions et des notes étudiantes.<br>
                Simple, rapide et sécurisée.
            </p>
        </div>

        <div class="slider-dots">
            <div class="dot active" onclick="goToSlide(0)"></div>
            <div class="dot" onclick="goToSlide(1)"></div>
            <div class="dot" onclick="goToSlide(2)"></div>
            <div class="dot" onclick="goToSlide(3)"></div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="home-footer mt-5">
        <div class="container">
            <div class="row g-4 pb-4" style="border-bottom: 1px solid rgba(255,255,255,0.07);">

                <div class="col-12 col-sm-6 col-lg-4">
                    <h5 class="fw-bold text-white mb-3">
                        <i class="bi bi-mortarboard-fill me-2" style="color: #F59E0B;"></i>EtuGestion
                    </h5>
                    <p class="small" style="color: #93C5FD;">
                        Plateforme académique dédiée à la gestion des inscriptions
                        et des résultats étudiants.
                    </p>
                    <div class="d-flex gap-3 mt-3">
                        <a href="#" class="text-white fs-5"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white fs-5"><i class="bi bi-whatsapp"></i></a>
                        <a href="#" class="text-white fs-5"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <h6 class="fw-bold text-white mb-3">Liens utiles</h6>
                    <ul class="list-unstyled small" style="color: #93C5FD;">
                        <li class="mb-2">
                            <a href="{{ route('about') }}" class="text-decoration-none" style="color: #93C5FD;">
                                <i class="bi bi-chevron-right me-1"></i>À propos
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('how-it-works') }}" class="text-decoration-none" style="color: #93C5FD;">
                                <i class="bi bi-chevron-right me-1"></i>Comment ça marche
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('privacy') }}" class="text-decoration-none" style="color: #93C5FD;">
                                <i class="bi bi-chevron-right me-1"></i>Politique de confidentialité
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('terms') }}" class="text-decoration-none" style="color: #93C5FD;">
                                <i class="bi bi-chevron-right me-1"></i>Conditions d'utilisation
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-12 col-sm-6 col-lg-2">
                    <h6 class="fw-bold text-white mb-3">Support</h6>
                    <ul class="list-unstyled small" style="color: #93C5FD;">
                        <li class="mb-2">
                            <a href="{{ route('help') }}" class="text-decoration-none" style="color: #93C5FD;">
                                <i class="bi bi-chevron-right me-1"></i>Aide
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('faq') }}" class="text-decoration-none" style="color: #93C5FD;">
                                <i class="bi bi-chevron-right me-1"></i>FAQ
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('report') }}" class="text-decoration-none" style="color: #93C5FD;">
                                <i class="bi bi-chevron-right me-1"></i>Signaler un problème
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <h6 class="fw-bold text-white mb-3">Contact</h6>
                    <ul class="list-unstyled small" style="color: #93C5FD;">
                        <li class="mb-2">
                            <i class="bi bi-envelope-fill me-2"></i>contact@etugestion.com
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-telephone-fill me-2"></i>+229 00 00 00 00
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-geo-alt-fill me-2"></i>Cotonou, Bénin
                        </li>
                    </ul>
                </div>

            </div>
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-3 gap-2">
                <p class="small mb-0 w-100 text-center" style="color: #475569;">
                    © {{ date('Y') }} EtuGestion — Tous droits réservés.
                </p>
            </div>
        </div>


        </div>
    </footer>

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/home-slider.js') }}"></script>
@endpush
