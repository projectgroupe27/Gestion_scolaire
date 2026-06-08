@php
    $role = Auth::user()->role;
    $personnel = Auth::user()->personnel ?? null;
    $etudiant = Auth::user()->etudiant ?? null;
    $enseignant = Auth::user()->enseignant ?? null;

    $nbContestations = 0;
    if (in_array($role, ['admin', 'personnel'])) {
        $nbContestations = \App\Models\Contestation::enAttente()->count();
    }
@endphp
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="sidebar" id="sidebar">
    {{-- Bouton fermeture (mobile uniquement) --}}
    <button class="sidebar-close" id="sidebarClose">
        <i class="bi bi-x-lg"></i>
    </button>
    {{-- ── Logo / Titre rôle ── --}}
    <div class="logo">
        @if ($role === 'admin')
            <h2>AD<span>MIN</span></h2>
            <p class="user-name">{{ Auth::user()->roleLabel ?? 'Administrateur' }}</p>
        @elseif($role === 'personnel')
            <h2>PER<span>SONNEL</span></h2>
            <p class="user-name">
                {{ optional($personnel)->service ?: 'Personnel' }}
                @if (optional($personnel)->poste)
                    — {{ $personnel->poste }}
                @endif
            </p>
        @elseif($role === 'enseignant')
            <h2>EN<span>SEIGNANT</span></h2>
            <p class="user-name">Grade — {{ optional($enseignant)->grade_enseignant ?? 'Enseignant' }}</p>
        @elseif($role === 'etudiant')
            <h2>ETU<span>DIANT</span></h2>
            <p class="user-name">{{ optional($etudiant)->matricule ?? 'Étudiant' }}</p>
        @endif
    </div>

    {{-- ── Navigation ── --}}
    <ul>

        {{-- ADMIN --}}
        @if ($role === 'admin')
            <li>
                <a href="{{ route('admin.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Tableau de bord
                </a>
            </li>
            <li>
                <a href="{{ route('etudiants.index') }}"
                    class="{{ request()->routeIs('etudiants.*') ? 'active' : '' }}">
                    <i class="fa fa-user-graduate"></i> Étudiants
                </a>
            </li>
            <li>
                <a href="{{ route('inscriptions.index') }}"
                    class="{{ request()->routeIs('inscriptions.*') ? 'active' : '' }}">
                    <i class="fa fa-clipboard-list"></i> Inscriptions
                </a>
            </li>
            <li>
                <a href="{{ route('entites.index') }}" class="{{ request()->routeIs('entites.*') ? 'active' : '' }}">
                    <i class="fa fa-book-open"></i> Structure Académique
                </a>
            </li>

            <li>
                <a href="{{ route('notes.index') }}" class="{{ request()->routeIs('notes.*') ? 'active' : '' }}">
                    <i class="fa fa-pen"></i> Gestion des notes étudiantes
                </a>
            </li>

            <li>
                <a href="{{ route('contestations.index') }}"
                    class="{{ request()->routeIs('contestations.*') ? 'active' : '' }}" style="position:relative">
                    <i class="bi bi-flag"></i> Contestations
                    @if ($nbContestations > 0)
                        <span
                            style="
                position:absolute;right:12px;top:50%;transform:translateY(-50%);
                background:#ef4444;color:#fff;font-size:0.7rem;font-weight:700;
                border-radius:999px;padding:2px 7px;min-width:20px;text-align:center">
                            {{ $nbContestations }}
                        </span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Utilisateurs
                </a>
            </li>
            <li>
                <a href="{{ route('parametres.admin') }}"
                    class="{{ request()->routeIs('parametres.*') ? 'active' : '' }}">
                    <i class="fa fa-cog"></i> Paramètres
                </a>
            </li>
        @endif

        {{-- PERSONNEL --}}
        @if ($role === 'personnel')
            <li>
                <a href="{{ route('personnels.dashboard') }}"
                    class="{{ request()->routeIs('personnels.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Tableau de bord
                </a>
            </li>
            <li>
                <a href="{{ route('etudiants.index') }}"
                    class="{{ request()->routeIs('etudiants.*') ? 'active' : '' }}">
                    <i class="bi bi-mortarboard-fill"></i> Étudiants
                </a>
            </li>
            <li>
                <a href="{{ route('inscriptions.index') }}"
                    class="{{ request()->routeIs('inscriptions.*') ? 'active' : '' }}">
                    <i class="fa fa-clipboard-list"></i> Inscriptions
                </a>
            </li>
            <li>
                <a href="{{ route('entites.index') }}" class="{{ request()->routeIs('entites.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3-fill"></i> Structure académique
                </a>
            </li>
            <li>
                <a href="{{ route('notes.index') }}" class="{{ request()->routeIs('notes.*') ? 'active' : '' }}">
                    <i class="fa fa-pen"></i> Gestion des notes étudiantes
                </a>
            </li>

            <li>
                <a href="{{ route('contestations.index') }}"
                    class="{{ request()->routeIs('contestations.*') ? 'active' : '' }}" style="position:relative">
                    <i class="bi bi-flag"></i> Contestations
                    @if ($nbContestations > 0)
                        <span
                            style="
                position:absolute;right:12px;top:50%;transform:translateY(-50%);
                background:#ef4444;color:#fff;font-size:0.7rem;font-weight:700;
                border-radius:999px;padding:2px 7px;min-width:20px;text-align:center">
                            {{ $nbContestations }}
                        </span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('enseignants.index') }}"
                    class="{{ request()->routeIs('enseignants.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge-fill"></i> Enseignants
                </a>
            </li>
            <li>
                <a href="{{ route('parametres.admin') }}"
                    class="{{ request()->routeIs('parametres.*') ? 'active' : '' }}">
                    <i class="fa fa-cog"></i> Paramètres
                </a>
            </li>
        @endif

        {{-- ENSEIGNANT --}}
        @if ($role === 'enseignant')
            <li>
                <a href="{{ route('enseignants.dashboard') }}"
                    class="{{ request()->routeIs('enseignants.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Tableau de bord
                </a>
            </li>
            <li>
                <a href="{{ route('notes.index') }}" class="{{ request()->routeIs('notes.*') ? 'active' : '' }}">
                    <i class="fa fa-pen"></i> Notes
                </a>
            </li>

            <li>
                <a href="{{ route('enseignant.contestations') }}"
                    class="{{ request()->routeIs('enseignant.contestations') ? 'active' : '' }}">
                    <i class="bi bi-flag"></i> Mes contestations
                    @if ($nbContestations > 0)
                        <span
                            style="
                position:absolute;right:12px;top:50%;transform:translateY(-50%);
                background:#ef4444;color:#fff;font-size:0.7rem;font-weight:700;
                border-radius:999px;padding:2px 7px;min-width:20px;text-align:center">
                            {{ $nbContestations }}
                        </span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('matieres.index') }}"
                    class="{{ request()->routeIs('matieres.*') ? 'active' : '' }}">
                    <i class="fa fa-book-open"></i> Mes matières
                </a>
            </li>
            <li>
                <a href="{{ route('enseignants.etudiants', $enseignant) }}">
                    <i class="fa fa-book-open"></i> Mes étudiant(e)s
                </a>
            </li>
            <li>
                <a href="{{ route('parametres.profil') }}"
                    class="{{ request()->routeIs('parametres.*') ? 'active' : '' }}">
                    <i class="fa fa-cog"></i> Paramètres
                </a>
            </li>
        @endif

        {{-- ÉTUDIANT --}}
        @if ($role === 'etudiant')
            <li>
                <a href="{{ route('etudiants.dashboard') }}"
                    class="{{ request()->routeIs('etudiants.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-fill"></i> Accueil
                </a>
            </li>
            <li>
                @if ($etudiant)
                    <a href="{{ route('etudiants.profil') }}"
                        class="{{ request()->routeIs('etudiants.profil') ? 'active' : '' }}">
                        <i class="bi bi-person-vcard-fill"></i> Données personnelles
                    </a>
                @else
                    <span
                        style="padding:12px 16px;color:#475569;display:flex;align-items:center;gap:12px;font-size:0.9rem">
                        <i class="bi bi-person-vcard-fill"></i> Données personnelles
                    </span>
                @endif
            </li>
            <li>
                <a href="{{ route('inscriptions.index') }}"
                    class="{{ request()->routeIs('inscriptions.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-check"></i> Mes inscriptions
                </a>
            </li>
            <li>
                <a href="{{ route('etudiant.notes') }}"
                    class="{{ request()->routeIs('etudiant.notes') ? 'active' : '' }}">
                    <i class="bi bi-mortarboard-fill"></i> Mes notes
                </a>
            </li>
            <li>
                <a href="{{ route('etudiant.cursus') }}"
                    class="{{ request()->routeIs('etudiants.cursus') ? 'active' : '' }}">
                    <i class="bi bi-mortarboard-fill"></i> Mon cursus académique
                </a>
            </li>
            <li>
                <a href="{{ route('parametres.profil') }}"
                    class="{{ request()->routeIs('parametres.*') ? 'active' : '' }}">
                    <i class="fa fa-cog"></i> Paramètres
                </a>
            </li>
        @endif

    </ul>

    {{-- ── Déconnexion ── --}}
    <div style="position:absolute;bottom:20px;left:20px;right:20px">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                style="width:100%;padding:12px;background:rgba(239,68,68,0.2);
                           color:#fca5a5;border:1px solid rgba(239,68,68,0.3);
                           border-radius:12px;cursor:pointer;font-size:14px">
                <i class="bi bi-box-arrow-right"></i> Déconnexion
            </button>
        </form>
    </div>

</div>
