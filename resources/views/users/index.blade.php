{{-- resources/views/users/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Gestion des utilisateurs')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <div>
            <h1><i class="bi bi-people me-2" style="color:#6366f1"></i>Utilisateurs</h1>
            <p>{{ $users->total() }} utilisateur(s) trouvé(s)</p>
        </div>
        @can('createEnseignant', \App\Models\User::class)
        <a href="{{ route('users.create') }}" class="btn-submit" style="text-decoration:none">
            <i class="bi bi-plus-lg"></i> Ajouter un utilisateur
        </a>
        @endcan
    </div>

    {{-- Alertes --}}
    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
    @endif
    @if(session('warning'))
        <div class="alert-warning-msg"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('warning') }}</div>
    @endif

    {{-- Filtres --}}
    <div class="filter-card" style="margin-bottom:20px">
        <form method="GET" action="{{ route('users.index') }}" class="filter-form">
            <div class="filter-grid">

                {{-- Recherche --}}
                <div class="filter-group">
                    <label>Recherche</label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Nom, email..."
                           value="{{ request('search') }}">
                </div>

                {{-- Rôle --}}
                <div class="filter-group">
                    <label>Rôle</label>
                    <select name="role" class="form-select">
                        <option value="">Tous les rôles</option>
                        <option value="enseignant" {{ request('role') === 'enseignant' ? 'selected' : '' }}>Enseignant</option>
                        <option value="etudiant"   {{ request('role') === 'etudiant'   ? 'selected' : '' }}>Étudiant</option>
                        <option value="personnel"  {{ request('role') === 'personnel'  ? 'selected' : '' }}>Personnel</option>
                    </select>
                </div>

                {{-- Statut --}}
                <div class="filter-group">
                    <label>Statut</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous</option>
                        <option value="actif"    {{ request('statut') === 'actif'    ? 'selected' : '' }}>Actif</option>
                        <option value="suspendu" {{ request('statut') === 'suspendu' ? 'selected' : '' }}>Suspendu</option>
                    </select>
                </div>

                {{-- Boutons --}}
                <div class="filter-group" style="justify-content:flex-end;flex-direction:row;align-items:flex-end;gap:8px">
                    <button type="submit" class="btn-submit">
                        <i class="fa fa-filter"></i> Filtrer
                    </button>
                    <a href="{{ route('users.index') }}" class="btn-cancel" style="text-decoration:none">
                        <i class="bi bi-x-lg"></i> Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Tableau --}}
    <div class="table-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Utilisateur</th>
                        <th>Rôle</th>
                        <th class="text-center">Statut</th>
                        <th class="text-center">Inscrit le</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td style="color:#475569">{{ $users->firstItem() + $loop->index }}</td>

                        {{-- Utilisateur --}}
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="student-name">{{ $user->name }}</div>
                                    <div style="font-size:.75rem;color:#64748b">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Rôle --}}
                        <td>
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
                                         padding:4px 10px;border-radius:20px;font-size:0.75rem;font-weight:600;
                                         display:inline-flex;align-items:center;gap:5px">
                                <i class="bi {{ $roleConfig['icon'] }}"></i>
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        {{-- Statut --}}
                        <td class="text-center">
                            @if($user->suspended_at)
                                <span class="status-rejete">
                                    <i class="bi bi-pause-circle"></i> Suspendu
                                </span>
                            @else
                                <span class="status-valide">
                                    <i class="bi bi-check-circle"></i> Actif
                                </span>
                            @endif
                        </td>

                        {{-- Date --}}
                        <td class="text-center" style="color:#64748b;font-size:.85rem">
                            {{ $user->created_at->format('d/m/Y') }}
                        </td>

                        {{-- Actions --}}
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">

                                {{-- Voir --}}
                                <a href="{{ route('users.show', $user) }}"
                                   class="btn-action btn-voir" title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- Éditer --}}
                                @can('update', $user)
                                <a href="{{ route('users.edit', $user) }}"
                                   class="btn-action btn-edit" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan

                                {{-- Changer rôle --}}
                                @can('changerRole', $user)
                                <div class="dropdown">
                                    <button class="btn-action btn-voir dropdown-toggle"
                                            data-bs-toggle="dropdown" title="Changer le rôle"
                                            style="border:none">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end"
                                        style="background:#1e293b;border:1px solid rgba(255,255,255,0.08)">
                                        @foreach(['admin','enseignant','personnel','etudiant'] as $role)
                                        @if($role !== $user->role)
                                        <li>
                                            <form action="{{ route('admin.users.changerRole', $user) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="role" value="{{ $role }}">
                                                <button class="dropdown-item small"
                                                        style="color:#e2e8f0;font-size:0.8rem">
                                                    {{ ucfirst($role) }}
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                        @endforeach
                                    </ul>
                                </div>
                                @endcan

                                {{-- Suspendre / Réactiver --}}
                                @can('suspendre', $user)
                                <form action="{{ route('users.suspendre', $user) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                            class="btn-action {{ $user->suspended_at ? 'btn-edit' : 'btn-delete' }}"
                                            title="{{ $user->suspended_at ? 'Réactiver' : 'Suspendre' }}"
                                            onclick="return confirm('{{ $user->suspended_at ? 'Réactiver' : 'Suspendre' }} cet utilisateur ?')">
                                        <i class="bi bi-{{ $user->suspended_at ? 'play-circle' : 'pause-circle' }}"></i>
                                    </button>
                                </form>
                                @endcan

                                {{-- Supprimer --}}
                                @can('delete', $user)
                                <form action="{{ route('users.destroy', $user) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="btn-action btn-delete" title="Supprimer"
                                            onclick="return confirm('Supprimer définitivement cet utilisateur ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endcan

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="bi bi-people"></i>
                                <p>Aucun utilisateur trouvé</p>
                                <small>Essayez de modifier vos filtres.</small>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($users->hasPages())
        <div style="display:flex;justify-content:space-between;align-items:center;
                    padding:12px 20px;border-top:1px solid rgba(255,255,255,0.06)">
            <small style="color:#64748b">
                Affichage de <strong style="color:#e2e8f0">{{ $users->firstItem() }}</strong>
                à <strong style="color:#e2e8f0">{{ $users->lastItem() }}</strong>
                sur <strong style="color:#e2e8f0">{{ $users->total() }}</strong>
            </small>
            {{ $users->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
        @endif

    </div>

</div>
@endsection