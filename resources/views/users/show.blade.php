@extends('layouts.app')

@section('title', 'Profil — ' . $user->name)

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <a href="{{ route('users.index') }}" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1><i class="bi bi-person me-2" style="color:#6366f1"></i>Profil utilisateur</h1>
            <p>Détails du compte et informations associées</p>
        </div>
        <div class="d-flex gap-2 ms-auto">
            @can('update', $user)
            <a href="{{ route('users.edit', $user) }}" class="btn-submit" style="text-decoration:none">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            @endcan
        </div>
    </div>

    {{-- Alertes --}}
    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
    @endif

    {{-- Carte identité --}}
    <div class="table-card" style="margin-bottom:20px">
        <div style="display:flex;align-items:center;gap:24px;padding:24px;flex-wrap:wrap">

            {{-- Avatar --}}
            <div style="width:90px;height:90px;border-radius:50%;
                        background:linear-gradient(135deg,#6366f1,#818cf8);
                        display:flex;align-items:center;justify-content:center;
                        font-size:2rem;font-weight:700;color:#fff;flex-shrink:0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            {{-- Infos --}}
            <div style="flex:1;min-width:200px">
                <div style="font-size:1.4rem;font-weight:700;color:#e2e8f0">
                    {{ $user->name }}
                </div>
                <div style="color:#64748b;font-size:0.85rem;margin-top:4px">
                    <i class="bi bi-envelope me-1"></i>{{ $user->email }}
                </div>
                <div style="margin-top:8px">
                    @php
                        $roleConfig = match($user->role) {
                            'admin'      => ['color' => '#f87171', 'bg' => 'rgba(248,113,113,0.1)', 'icon' => 'bi-shield-fill'],
                            'enseignant' => ['color' => '#818cf8', 'bg' => 'rgba(129,140,248,0.1)', 'icon' => 'bi-mortarboard-fill'],
                            'etudiant'   => ['color' => '#34d399', 'bg' => 'rgba(52,211,153,0.1)',  'icon' => 'bi-person-fill'],
                            'personnel'  => ['color' => '#fbbf24', 'bg' => 'rgba(251,191,36,0.1)',  'icon' => 'bi-briefcase-fill'],
                            default      => ['color' => '#94a3b8', 'bg' => 'rgba(148,163,184,0.1)', 'icon' => 'bi-person'],
                        };
                    @endphp
                    <span style="background:{{ $roleConfig['bg'] }};color:{{ $roleConfig['color'] }};
                                 padding:4px 12px;border-radius:20px;font-size:0.78rem;font-weight:600;
                                 display:inline-flex;align-items:center;gap:5px">
                        <i class="bi {{ $roleConfig['icon'] }}"></i>
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
            </div>

            {{-- Statut --}}
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:8px">
                @if($user->suspended_at)
                    <span class="status-rejete"><i class="bi bi-pause-circle"></i> Suspendu</span>
                    <small style="color:#64748b;font-size:0.75rem">
                        Depuis le {{ $user->suspended_at->format('d/m/Y') }}
                    </small>
                @else
                    <span class="status-valide"><i class="bi bi-check-circle"></i> Actif</span>
                @endif

                {{-- Action suspendre --}}
                @can('suspendre', $user)
                <form action="{{ route('users.suspendre', $user) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="btn-action {{ $user->suspended_at ? 'btn-edit' : 'btn-delete' }}"
                            style="width:auto;padding:5px 12px;font-size:0.78rem"
                            onclick="return confirm('{{ $user->suspended_at ? 'Réactiver' : 'Suspendre' }} cet utilisateur ?')">
                        <i class="bi bi-{{ $user->suspended_at ? 'play-circle' : 'pause-circle' }}"></i>
                        {{ $user->suspended_at ? 'Réactiver' : 'Suspendre' }}
                    </button>
                </form>
                @endcan
            </div>

        </div>

        {{-- Infos secondaires --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
                    gap:16px;padding:20px 24px;border-top:1px solid rgba(255,255,255,0.06)">
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Inscrit le</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $user->created_at->format('d/m/Y') }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Dernière connexion</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $user->last_login_at?->format('d/m/Y H:i') ?? '—' }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Mis à jour le</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $user->updated_at->format('d/m/Y') }}
                </div>
            </div>
        </div>
    </div>

    {{-- Profil associé --}}
    @if($user->enseignant)
    <div class="table-card" style="margin-bottom:20px">
        <div style="padding:16px 20px;border-bottom:1px solid rgba(255,255,255,0.06)">
            <h2 style="font-size:1rem;font-weight:600;color:#e2e8f0;margin:0">
                <i class="bi bi-mortarboard-fill me-2" style="color:#818cf8"></i>Profil enseignant
            </h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
                    gap:16px;padding:20px 24px">
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Téléphone</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $user->enseignant->telephone ?? '—' }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Sexe</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $user->enseignant->sexe === 'M' ? 'Masculin' : 'Féminin' }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Grade</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $user->enseignant->grade_enseignant ?? '—' }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Département</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $user->enseignant->departement?->nom ?? '—' }}
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($user->personnel)
    <div class="table-card" style="margin-bottom:20px">
        <div style="padding:16px 20px;border-bottom:1px solid rgba(255,255,255,0.06)">
            <h2 style="font-size:1rem;font-weight:600;color:#e2e8f0;margin:0">
                <i class="bi bi-briefcase-fill me-2" style="color:#fbbf24"></i>Profil personnel
            </h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
                    gap:16px;padding:20px 24px">
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Téléphone</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $user->personnel->telephone ?? '—' }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Sexe</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $user->personnel->sexe === 'M' ? 'Masculin' : 'Féminin' }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Poste</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $user->personnel->poste ?? '—' }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Service</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $user->personnel->service ?? '—' }}
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($user->etudiant)
    <div class="table-card">
        <div style="padding:16px 20px;border-bottom:1px solid rgba(255,255,255,0.06)">
            <h2 style="font-size:1rem;font-weight:600;color:#e2e8f0;margin:0">
                <i class="bi bi-person-fill me-2" style="color:#34d399"></i>Profil étudiant
            </h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
                    gap:16px;padding:20px 24px">
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Matricule</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    <span class="badge-niveau">{{ $user->etudiant->matricule ?? '—' }}</span>
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Téléphone</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $user->etudiant->telephone ?? '—' }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Sexe</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $user->etudiant->sexe === 'M' ? 'Masculin' : 'Féminin' }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Voir profil complet</div>
                <div style="margin-top:4px">
                    <a href="{{ route('etudiants.show', $user->etudiant) }}"
                       class="btn-action btn-voir" style="width:auto;padding:4px 12px;font-size:0.78rem">
                        <i class="bi bi-eye"></i> Voir
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection