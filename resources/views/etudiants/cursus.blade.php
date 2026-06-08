@extends('layouts.app')

@section('title', 'Mon cursus académique')

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/cursus.css') }}" rel="stylesheet">
@endpush

@section('content')
    @php
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $inscriptionAnnee = $inscriptions->sortByDesc('annee_academique')->first();
        $anneeCourante = $inscriptionAnnee?->annee_academique;
        $totalMatieres = $inscriptionAnnee?->filiere?->matieres->count() ?? 0;
        $notesAnnee = collect($notesParAnnee)->get($anneeCourante, collect());
        $totalCreditsGlobal = $totalCredits;

        // ── Calcul des matières réellement admises (note finale >= 10) ──
        $matieresAdmises = collect();
        foreach ($notesAnnee->groupBy('matiere_id') as $matiereId => $groupNotes) {
            $normale = $groupNotes->where('session', 'normale')->first();
            $rattrapage = $groupNotes->where('session', 'rattrapage')->first();
            $noteNormale = $normale?->note ?? 0;
            $noteRattrapage = $rattrapage?->note ?? null;

            // Rattrapage remplace normale seulement si normale < 10
            $noteFinale = $noteNormale < 10 && $noteRattrapage !== null ? $noteRattrapage : $noteNormale;

            if ($noteFinale >= 10) {
                $matieresAdmises->push($matiereId);
            }
        }

        $totalMatiereValide = $matieresAdmises->count();

        $nbAdmises = $matieresAdmises->count();
        $releveDisponible = $totalMatieres > 0 && $nbAdmises >= $totalMatieres;
    @endphp

    <div class="page-wrapper">

        {{-- En-tête --}}
        <div class="page-header">
            <a href="{{ route('etudiants.dashboard') }}" class="back-btn">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1><i class="bi bi-mortarboard-fill me-2" style="color:#6366f1"></i>Mon cursus académique</h1>
                <p>{{ $etudiant->prenom }} {{ $etudiant->nom }} — Matricule : {{ $etudiant->matricule ?? '—' }}</p>
            </div>

            {{--  Boutons dans le header --}}
            <div class="d-flex gap-2 ms-auto">
                {{-- Télécharger le cursus PDF --}}
                <a href="{{ route('etudiants.cursus.pdf') }}" class="btn-submit"
                    style="text-decoration:none;background:rgba(99,102,241,0.15);
                      color:#818cf8;border:1px solid rgba(99,102,241,0.3)">
                    <i class="bi bi-file-earmark-pdf"></i> Télécharger mon cursus
                </a>
                <div>
                    @if ($releveDisponible)
                        <a href="{{ route('etudiants.releve', ['etudiant' => $etudiant->id, 'annee' => $anneeCourante]) }}"
                            class="btn-voir-detail "
                            style="color:#34d399;border-color:rgba(16,185,129,0.3);white-space:nowrap">
                            <i class="bi bi-file-earmark-pdf"></i> Relevé
                        </a>
                    @else
                        @php
                            $complet =  $totalMatiereValide >= $totalMatieres;

                            $bg = $complet ? 'rgba(16,185,129,0.12)' : 'rgba(245,158,11,0.12)';

                            $border = $complet ? 'rgba(16,185,129,0.3)' : 'rgba(245,158,11,0.3)';

                            $color = $complet ? '#6ee7b7' : '#fcd34d';

                            $icon = $complet ? 'bi-check-circle-fill' : 'bi-hourglass-split';
                        @endphp

                        <span
                            style="
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:6px 12px;
        border-radius:999px;
        background:{{ $bg }};
        border:1px solid {{ $border }};
        color:{{ $color }};
        font-size:0.78rem;
        font-weight:600;
        white-space:nowrap;
    ">
                            <i class="bi {{ $icon }}"></i>

                            {{  $totalMatiereValide }}/{{ $totalMatieres }}
                            matière(s) validée(s)
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Résumé crédits --}}
        @if ($inscriptions->isNotEmpty())
            <div class="credits-summary">
                @foreach ($inscriptions as $inscription)
                    @php
                        $notesAnneeInsc = $notesParAnnee[$inscription->annee_academique] ?? collect();
                        $creditsValides = $notesAnneeInsc
                            ->filter(fn($n) => ($n->note ?? 0) >= 10)
                            ->sum(fn($n) => $n->matiere?->credit ?? 0);
                        $totalCreditsFil = $inscription->filiere?->matieres?->sum('credit') ?? 0;
                    @endphp
                    <div class="credit-card">
                        <div class="credit-label">{{ $inscription->annee_academique }}</div>
                        <div class="credit-filiere">{{ optional($inscription->filiere)->nom ?? '—' }}</div>
                        <div class="credit-niveau">
                            <span class="badge-niveau">{{ $inscription->niveau ?? '—' }}</span>
                        </div>
                        @if ($notesAnneeInsc->isNotEmpty())
                            <div class="credit-count">
                                <i class="bi bi-award"></i>
                                {{ $creditsValides }} / {{ $totalCreditsFil }} crédits validés
                            </div>
                        @endif
                    </div>
                @endforeach

                {{--  Total général depuis $totalCreditsGlobal --}}
                <div class="credit-card credit-total">
                    <div class="credit-label">Total général</div>
                    <div class="credit-count" style="font-size:1.5rem;color:#818cf8">
                        {{ $creditsValides }} crédits validés
                    </div>
                </div>
            </div>
        @endif

        {{-- Pas de données --}}
        @if ($inscriptions->isEmpty())
            <div class="empty-state">
                <i class="bi bi-mortarboard"></i>
                <p>Aucune inscription trouvée</p>
                <small>Votre cursus apparaîtra ici après votre première inscription validée</small>
            </div>
        @else
            {{-- Parcours par année --}}
            @foreach ($inscriptions as $inscription)
                @php
                    $annee = $inscription->annee_academique;
                    $notes = $notesParAnnee->get($annee, collect());
                    $moyenne = $moyennesParAnnee[$annee] ?? null;

                    // Notes finales (rattrapage remplace normale si < 10)
                    $notesFinales = collect();
                    foreach ($notes->groupBy('matiere_id') as $matiereId => $groupNotes) {
                        $rattrapage = $groupNotes->where('session', 'rattrapage')->first();
                        $normale = $groupNotes->where('session', 'normale')->first();
                        $notesFinales->push([
                            'matiere' => $normale?->matiere ?? $rattrapage?->matiere,
                            'normale' => $normale,
                            'rattrapage' => $rattrapage,
                            'finale' => $rattrapage ?? $normale,
                        ]);
                    }
                @endphp

                <div class="annee-section">

                    {{-- Header année --}}
                    <div class="annee-header">
                        <div class="annee-info">
                            <span class="annee-badge">{{ $annee }}</span>
                            <span class="annee-filiere">{{ optional($inscription->filiere)->nom ?? '—' }}</span>
                            <span class="badge-niveau ms-2">{{ $inscription->niveau ?? '—' }}</span>
                        </div>
                        @if ($moyenne !== null)
                            <span
                                style="font-weight:700;font-size:0.95rem;
                                     color:{{ $moyenne >= 10 ? '#34d399' : '#f87171' }}">
                                Moyenne : {{ number_format($moyenne, 2) }}/20
                            </span>
                        @endif
                    </div>

                    {{-- Tableau notes --}}
                    @if ($notes->isEmpty())
                        <div class="no-notes">
                            <i class="bi bi-hourglass-split"></i>
                            Les notes ne sont pas encore disponibles pour cette année.
                        </div>
                    @else
                        <div class="table-card" style="margin-bottom:0;border-radius:0 0 16px 16px">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Matière</th>
                                            <th class="text-center">Crédit</th>
                                            <th class="text-center">Session normale</th>
                                            <th class="text-center">Session rattrapage</th>
                                            <th class="text-center">Note finale</th>
                                            <th class="text-center">Appréciation</th>
                                            <th class="text-center">Résultat</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($notesFinales->sortBy(fn($n) => $n['matiere']?->nom) as $row)
                                            @php
                                                $finale = $row['finale'];
                                                $noteVal = $finale?->note;
                                                $reussie = ($noteVal ?? 0) >= 10;
                                                $estRattra = $row['rattrapage'] !== null;
                                            @endphp
                                            <tr class="{{ $reussie ? 'row-success' : 'row-fail' }}">
                                                <td>
                                                    <div class="matiere-nom">{{ $row['matiere']?->nom ?? '—' }}</div>
                                                    @if ($row['matiere']?->code)
                                                        <div class="matiere-code">{{ $row['matiere']->code }}</div>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge-niveau">{{ $row['matiere']?->credit ?? 1 }}</span>
                                                </td>
                                                <td class="text-center">
                                                    @if ($row['normale'])
                                                        <span
                                                            class="{{ ($row['normale']->note ?? 0) >= 10 ? 'note-ok' : 'note-fail' }}">
                                                            {{ number_format($row['normale']->note, 2) }}
                                                        </span>
                                                    @else
                                                        <span style="color:#475569">—</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if ($row['rattrapage'])
                                                        <span
                                                            class="{{ ($row['rattrapage']->note ?? 0) >= 10 ? 'note-ok' : 'note-fail' }}">
                                                            {{ number_format($row['rattrapage']->note, 2) }}
                                                        </span>
                                                    @else
                                                        <span style="color:#475569">—</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if ($noteVal !== null)
                                                        <span class="note-finale {{ $reussie ? 'note-ok' : 'note-fail' }}">
                                                            {{ number_format($noteVal, 2) }}
                                                            @if ($estRattra)
                                                                <small style="font-size:0.7rem;opacity:0.7">(R)</small>
                                                            @endif
                                                        </span>
                                                    @else
                                                        <span style="color:#475569">—</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="appreciation">{{ $finale?->appreciation ?? '—' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    @if ($noteVal !== null)
                                                        @if ($reussie)
                                                            <span class="status-valide">
                                                                <i class="bi bi-check-lg"></i> Validé
                                                            </span>
                                                        @else
                                                            <span class="status-rejete">
                                                                <i class="bi bi-x-lg"></i> Non validé
                                                            </span>
                                                        @endif
                                                    @else
                                                        <span class="status-attente">En attente</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                </div>
            @endforeach

        @endif

    </div>
@endsection
