@extends('layouts.app')
@section('title', 'Tableau de bord — Enseignant')

@section('content')
    @php
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $enseignant = $user->enseignant;
    @endphp

    <div class="main">

        {{-- TOPBAR --}}
        <div class="topbar">
            <button class="hamburger" id="hamburgerBtn">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h4 class="welcome-text">
                    Bienvenue, <span>{{ optional($enseignant)->nom_complet ?? $user->prenom . ' ' . $user->nom }}</span>
                </h4>
                {{-- — Grade affiché --}}
                <p style="font-size:0.8rem;margin:0;color:#64748b">
                    Année académique {{ $annee }}
                    @if($enseignant?->grade_enseignant)
                        · <span style="color:#818cf8">{{ $enseignant->grade_enseignant }}</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="px-3 py-4">

            @if(session('success'))
                <div class="alert-success mb-3"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
            @endif

            {{-- ── CARDS STATS ── --}}
            <div class="cards">

                <div class="card-box">
                    <div class="icon bg1"><i class="fa fa-book-open"></i></div>
                    <div class="stat-value">
                        <h3>{{ $matieres->count() }}</h3>
                    </div>
                    <p>Matière(s) enseignée(s)</p>
                </div>

                <div class="card-box">
                    <div class="icon bg2"><i class="fa fa-user-graduate"></i></div>
                    <div class="stat-value">
                        <h3>{{ $notesParMatiere->sum('total_etudiants') }}</h3>
                    </div>
                    <p>Étudiants suivis</p>
                </div>

                @php
                    $totalNotes = $notesParMatiere->sum('total_etudiants');
                    $totalAdmis = $notesParMatiere->sum(
                        fn($m) => $m['total_etudiants'] > 0
                            ? round(($m['taux_reussite'] * $m['total_etudiants']) / 100)
                            : 0,
                    );
                    $tauxGlobal = $totalNotes > 0 ? round(($totalAdmis / $totalNotes) * 100, 1) : null;
                @endphp

                <div class="card-box">
                    <div class="icon bg3"><i class="fa fa-chart-line"></i></div>
                    <div class="stat-value">
                        <h3>{{ $tauxGlobal !== null ? $tauxGlobal . '%' : '—' }}</h3>
                    </div>
                    <p>Taux de réussite global</p>
                </div>

                <div class="card-box">
                    <div class="icon bg4"><i class="bi bi-exclamation-triangle"></i></div>
                    <div class="stat-value">
                        <h3>{{ $matieresSansNotes->count() }}</h3>
                    </div>
                    <p>Matière(s) sans notes</p>
                </div>

            </div>

            {{-- ── CONTENU PRINCIPAL ── --}}
            @if($notesParMatiere->isEmpty())
                <div class="empty-state">
                    <i class="fa fa-book-open"></i>
                    <p>Aucune matière assignée pour cette année</p>
                </div>
            @else
                @php
                    $grouped = $notesParMatiere->groupBy(
                        fn($item) => optional($item['matiere']->filiere)->nom ?? '—'
                    );
                @endphp

                @foreach($grouped as $filiereNom => $items)
                    @php
                        preg_match('/\(([^)]+)\)/', $filiereNom, $matches);
                        $sigle = $matches[1] ?? $filiereNom;

                        $parSemestre = $items->groupBy(
                            fn($item) => optional($item['matiere']->semestre)->nom ?? 'Sans semestre'
                        );
                    @endphp

                    <div style="margin-bottom:24px">

                        {{-- Header filière --}}
                        <div style="background:rgba(99,102,241,0.1);border:1px solid rgba(99,102,241,0.2);
                                    border-radius:10px;padding:10px 16px;margin-bottom:12px;
                                    display:flex;align-items:center;gap:10px">
                            <span class="badge-niveau" style="background:rgba(99,102,241,0.3);color:#a5b4fc">
                                {{ $sigle }}
                            </span>
                            <span style="color:#94a3b8;font-size:0.85rem">{{ $filiereNom }}</span>
                        </div>

                        <div class="table-card">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Matière</th>
                                            <th class="text-center">Semestre</th>
                                            <th class="text-center">Crédits</th>
                                            <th class="text-center">Étudiants</th>
                                            <th class="text-center">Taux réussite</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($parSemestre as $semestreNom => $sItems)

                                            {{-- Ligne séparatrice semestre --}}
                                            <tr>
                                                <td colspan="6"
                                                    style="background:rgba(255,255,255,0.03);
                                                           color:#6366f1;font-size:0.75rem;font-weight:600;
                                                           text-transform:uppercase;letter-spacing:0.06em;
                                                           padding:6px 16px">
                                                    <i class="bi bi-calendar3 me-1"></i> {{ $semestreNom }}
                                                </td>
                                            </tr>

                                            @foreach($sItems as $item)
                                                @php
                                                    $matiere      = $item['matiere'];
                                                    $total        = $item['total_etudiants'];
                                                    $tauxReussite = $item['taux_reussite'];
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="student-name">{{ $matiere->nom }}</div>
                                                        @if($matiere->code)
                                                            <div class="student-matricule">{{ $matiere->code }}</div>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge-niveau">{{ $semestreNom }}</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge-niveau">{{ $matiere->credit ?? '—' }}</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span style="color:{{ $total > 0 ? '#e2e8f0' : '#475569' }};
                                                                     font-weight:{{ $total > 0 ? '600' : '400' }}">
                                                            {{ $total }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        @if($tauxReussite !== null)
                                                            @php
                                                                $couleur = $tauxReussite >= 70
                                                                    ? '#34d399'
                                                                    : ($tauxReussite >= 50 ? '#fbbf24' : '#f87171');
                                                            @endphp
                                                            <span style="font-weight:700;color:{{ $couleur }}">
                                                                {{ $tauxReussite }}%
                                                            </span>
                                                        @else
                                                            <span style="color:#475569">—</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="{{ route('notes.index', ['matiere_id' => $matiere->id, 'annee_academique' => $annee]) }}"
                                                           class="btn-action btn-voir"
                                                           style="width:auto;padding:4px 10px;font-size:0.78rem"
                                                           title="Voir les notes">
                                                            <i class="bi bi-eye"></i> Voir notes
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach

                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                @endforeach
            @endif

        </div> {{-- fin .px-3.py-4 --}}

    </div> {{-- fin .main --}}

@endsection