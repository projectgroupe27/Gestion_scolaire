<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gestion Étudiants')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #0F1B2D;
            color: #CBD5E1;
            min-height: 100vh;
        }

        /* Navbar */
        .public-navbar {
            background-color: #1E3A5F;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .public-navbar .navbar-brand {
            color: white;
            font-weight: 700;
            font-size: 1.3rem;
            text-decoration: none;
        }
        .public-navbar .nav-link {
            color: rgba(255,255,255,0.75);
            font-size: 0.9rem;
        }
        .public-navbar .nav-link:hover { color: white; }
        .public-navbar .btn-login {
            border: 1px solid rgba(255,255,255,0.4);
            color: white;
            border-radius: 6px;
            padding: 5px 16px;
            font-size: 0.85rem;
            text-decoration: none;
        }
        .public-navbar .btn-login:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .public-navbar .btn-register {
            background-color: #F59E0B;
            color: white;
            border-radius: 6px;
            padding: 5px 16px;
            font-size: 0.85rem;
            text-decoration: none;
            font-weight: 600;
        }
        .public-navbar .btn-register:hover {
            background-color: #D97706;
            color: white;
        }

        /* Contenu */
        .public-content {
            max-width: 820px;
            margin: 0 auto;
            padding: 48px 24px 80px;
        }

        /* Titres */
        .public-content h1 {
            color: white;
            font-weight: 700;
            font-size: 1.9rem;
        }
        .public-content h5 {
            color: #93C5FD;
            font-weight: 600;
            margin-top: 2rem;
            margin-bottom: 0.4rem;
        }
        .public-content p,
        .public-content .text-muted {
            color: #94A3B8 !important;
            line-height: 1.75;
        }
        .public-content small,
        .public-content .small {
            color: #64748B !important;
        }

        /* Séparateur */
        .public-divider {
            border: none;
            border-top: 2px solid #F59E0B;
            width: 50px;
            margin: 10px 0 28px;
            opacity: 1;
        }

        
        .btn-back:hover {
            background: rgba(255,255,255,0.06);
            color: white;
            border-color: rgba(255,255,255,0.35);
        }

        
       
        /* Accordion FAQ */
        .accordion-item {
            background-color: #1A2E4A !important;
            border: 1px solid rgba(255,255,255,0.07) !important;
            border-radius: 8px !important;
            margin-bottom: 8px;
        }
        .accordion-button {
            background-color: #1A2E4A !important;
            color: #93C5FD !important;
            font-weight: 600;
            border-radius: 8px !important;
            box-shadow: none !important;
        }
        .accordion-button:not(.collapsed) {
            background-color: #162438 !important;
            color: white !important;
        }
        .accordion-body {
            color: #94A3B8;
            background-color: #162438;
            border-radius: 0 0 8px 8px;
        }

        /* Formulaire */
        .form-control, .form-select {
            background-color: #162438 !important;
            border: 1px solid rgba(255,255,255,0.12) !important;
            color: #CBD5E1 !important;
            border-radius: 7px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #3B82F6 !important;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15) !important;
            color: white !important;
        }
        .form-control::placeholder { color: #475569 !important; }
        .form-label { color: #93C5FD; font-size: 0.85rem; font-weight: 600; }

        /* Alert info */
        .public-alert {
            background-color: #1A2E4A;
            border: 1px solid rgba(59,130,246,0.3);
            border-radius: 8px;
            color: #93C5FD;
            padding: 14px 18px;
        }

      
        /* Footer 
        .public-footer {
            background-color: #0A1628;
            border-top: 1px solid rgba(255,255,255,0.06);
            padding: 16px 0;
            text-align: center;
            color: #475569;
            font-size: 0.8rem;
        }*/
    </style>

    @stack('styles')
</head>
<body>

{{-- Navbar --}}
<nav class="public-navbar">
    <div class="container d-flex align-items-center justify-content-between">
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
        <div class="d-flex align-items-center gap-2">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-register">
                    <i class="bi bi-speedometer2 me-1"></i>Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Se connecter
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-register">
                        <i class="bi bi-person-plus me-1"></i>S'inscrire
                    </a>
                @endif
            @endauth
        </div>
    </div>
</nav>

{{-- Contenu --}}
<div class="public-content">

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>