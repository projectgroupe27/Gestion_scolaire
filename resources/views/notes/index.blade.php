@extends('layouts.app')
@section('title', 'Notes — Administration')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/notes.css') }}" rel="stylesheet">
    <style>
        .th-session {
            background: rgba(99, 102, 241, 0.08);
            color: #818cf8;
            text-align: center;
        }
        .th-sub {
            background: rgba(99, 102, 241, 0.04);
            color: #94a3b8;
            font-weight: 400;
            font-size: 0.78rem;
            text-align: center;
        }
        .sep-left {
            border-left: 1.5px solid rgba(255, 255, 255, 0.1) !important;
        }
    </style>
@endpush
@section('content')
    <div class="page-wrapper">

        {{-- En-tête --}}
        <div class="page-header">
            <div>
                <h1><i class="fa fa-pen me-2" style="color:#6366f1"></i>Notes</h1>
                <p>Vue consolidée (normale · rattrapage · finale)</p>
            </div>
            @if (Auth::user()->isAdmin() || Auth::user()->isPersonnel())
                <a href="{{ route('notes.choisir-entite') }}" class="btn-submit ms-auto">
                    <i class="bi bi-plus-lg"></i> Saisir des notes
                </a>
            @endif
        </div>

        {{-- Alertes --}}
        @if (session('success'))
            <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif

        {{-- Filtres --}}
        <div class="filter-card">
            <form method="GET" action="{{ route('notes.index') }}" class="filter-form">
                <div class="filter-grid">
                    <div class="filter-group">
                        <label>Matière</label>
                        <select name="matiere_id" class="form-select">
                            <option value="">Toutes les matières</option>
                            @foreach ($matieres as $matiere)
                                <option value="{{ $matiere->id }}"
                                    {{ request('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                    {{ $matiere->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Année académique</label>
                        <input type="text" name="annee_academique" class="form-control"
                            value="{{ request('annee_academique') }}" placeholder="ex: 2025-2026">
                    </div>
                    <div class="filter-group" style="justify-content:flex-end;flex-direction:row;align-items:flex-end">
                        <button type="submit" class="btn-submit"><i class="fa fa-filter"></i> Filtrer</button>
                        <a href="{{ route('notes.index') }}" class="btn-cancel ms-2"><i class="bi bi-x-lg"></i></a>
                    </div>
                </div>
            </form>
        </div>

        {{-- Regroupement par étudiant + matière + année --}}
        @php
            $items = $notes instanceof \Illuminate\Pagination\AbstractPaginator
                ? collect($notes->items())
                : $notes;

            $lignes = $items
                ->groupBy(fn($n) => ($n->etudiant_id ?? 0)
                    . '|' . ($n->matiere_id ?? 0)
                    . '|' . ($n->annee_academique ?? ''))
                ->map(function ($group) {
                    $normale    = $group->firstWhere('session', 'normale');
                    $rattrapage = $group->firstWhere('session', 'rattrapage');

                    $noteNormale    = $normale?->note ?? null;
                    $noteRattrapage = $rattrapage?->note ?? null;

                    if ($noteNormale !== null && $noteNormale < 10 && $noteRattrapage !== null) {
                        $noteFinale   = $noteRattrapage;
                        $sourceFinale = 'rattrapage';
                    } elseif ($noteNormale !== null) {
                        $noteFinale   = $noteNormale;
                        $sourceFinale = 'normale';
                    } elseif ($noteRattrapage !== null) {
                        $noteFinale   = $noteRattrapage;
                        $sourceFinale = 'rattrapage';
                    } else {
                        $noteFinale   = null;
                        $sourceFinale = null;
                    }

                    $ref = $group->first();

                    return (object) [
                        'etudiant'            => $ref->etudiant,
                        'matiere'             => $ref->matiere,
                        'annee_academique'    => $ref->annee_academique,
                        'normale'             => $normale,
                        'rattrapage'          => $rattrapage,
                        'noteFinale'          => $noteFinale,
                        'sourceFinale'        => $sourceFinale,
                        'validee'             => $ref->validee,
                        'noteNormaleModel'    => $normale,
                        'noteRattrapageModel' => $rattrapage,
                        'ref'                 => $ref,
                    ];
                })
                ->values();
        @endphp

        <div class="result-count">{{ $lignes->count() }} ligne(s) affichée(s)</div>

        @if ($lignes->isEmpty())
            <div class="empty-state">
                <i class="fa fa-pen"></i>
                <p>Aucune note trouvée</p>
            </div>
        @else
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th rowspan="2">Étudiant</th>
                                <th rowspan="2">Matière</th>
                                <th colspan="2" class="th-session sep-left">Session</th>
                                <th rowspan="2" class="text-center sep-left">Note finale /20</th>
                                <th rowspan="2" class="text-center">Résultat</th>
                                <th rowspan="2" class="text-center">Statut</th>
                                <th rowspan="2" class="text-center">Année</th>
                                <th rowspan="2" class="text-end">Actions</th>
                            </tr>
                            <tr>
                                <th class="th-sub sep-left">Normale</th>
                                <th class="th-sub">Rattrapage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lignes as $ligne)
                                @php
                                    $noteFinale  = $ligne->noteFinale;
                                    $reussie     = ($noteFinale ?? 0) >= 10;
                                    $estRattra   = $ligne->sourceFinale === 'rattrapage';

                                    $appreciation = $estRattra
                                        ? ($ligne->rattrapage?->appreciation ?? $ligne->normale?->appreciation ?? '—')
                                        : ($ligne->normale?->appreciation ?? '—');

                                    $noteRetenue = $estRattra
                                        ? $ligne->noteRattrapageModel
                                        : $ligne->noteNormaleModel;

                                    $modalId = 'modal-' . ($ligne->etudiant?->id ?? 0)
                                        . '-' . ($ligne->matiere?->id ?? 0)
                                        . '-' . str_replace('-', '', $ligne->annee_academique ?? '');
                                @endphp
                                <tr class="{{ $noteFinale !== null ? ($reussie ? 'row-success' : 'row-fail') : '' }}">

                                    {{-- Étudiant --}}
                                    <td>
                                        <div class="student-cell">
                                            <div class="student-avatar">
                                                {{ strtoupper(substr($ligne->etudiant?->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($ligne->etudiant?->nom ?? '', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="student-name">
                                                    {{ $ligne->etudiant?->prenom }} {{ $ligne->etudiant?->nom }}
                                                </div>
                                                <div class="student-matricule">
                                                    {{ $ligne->etudiant?->matricule ?? '—' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Matière --}}
                                    <td>
                                        <div class="student-name">{{ $ligne->matiere?->nom ?? '—' }}</div>
                                        @if ($ligne->matiere?->code)
                                            <div class="student-matricule">{{ $ligne->matiere->code }}</div>
                                        @endif
                                    </td>

                                    {{-- Normale --}}
                                    <td class="text-center sep-left">
                                        @if ($ligne->normale)
                                            <span class="{{ ($ligne->normale->note ?? 0) >= 10 ? 'note-ok' : 'note-fail' }}"
                                                style="font-weight:700">
                                                {{ number_format($ligne->normale->note, 2) }}
                                            </span>
                                        @else
                                            <span style="color:#475569">—</span>
                                        @endif
                                    </td>

                                    {{-- Rattrapage --}}
                                    <td class="text-center">
                                        @if ($ligne->rattrapage)
                                            <span class="{{ ($ligne->rattrapage->note ?? 0) >= 10 ? 'note-ok' : 'note-fail' }}"
                                                style="font-weight:700">
                                                {{ number_format($ligne->rattrapage->note, 2) }}
                                            </span>
                                        @else
                                            <span style="color:#475569">—</span>
                                        @endif
                                    </td>

                                    {{-- Note finale --}}
                                    <td class="text-center sep-left">
                                        @if ($noteFinale !== null)
                                            <span class="note-finale {{ $reussie ? 'note-ok' : 'note-fail' }}"
                                                style="font-weight:700">
                                                {{ number_format($noteFinale, 2) }}
                                                @if ($estRattra)
                                                    <small style="font-size:0.7rem;opacity:0.7">(R)</small>
                                                @endif
                                            </span>
                                        @else
                                            <span style="color:#475569">—</span>
                                        @endif
                                    </td>

                                    {{-- Résultat --}}
                                    <td class="text-center">
                                        @if ($noteFinale !== null)
                                            @if ($reussie)
                                                <span class="status-valide">
                                                    <i class="bi bi-check-lg me-1"></i>Validé
                                                </span>
                                            @else
                                                <span class="status-rejete">
                                                    <i class="bi bi-x-lg me-1"></i>Non validé
                                                </span>
                                            @endif
                                        @else
                                            <span class="status-attente">En attente</span>
                                        @endif
                                    </td>

                                    {{-- Statut de validation --}}
                                    <td class="text-center">
                                        @if ($noteRetenue?->validee)
                                            <span class="status-valide">
                                                <i class="bi bi-lock-fill me-1"></i>Validée
                                            </span>
                                        @else
                                            <span class="status-attente">En cours</span>
                                        @endif
                                    </td>

                                    {{-- Année --}}
                                    <td class="text-center">{{ $ligne->annee_academique }}</td>

                                    {{-- Actions --}}
                                    <td>
                                        <div class="action-btns">

                                            {{-- Voir --}}
                                            <button type="button"
                                                class="btn-action btn-voir"
                                                title="Voir les notes"
                                                data-bs-toggle="modal"
                                                data-bs-target="#{{ $modalId }}">
                                                <i class="bi bi-eye"></i>
                                            </button>

                                            {{-- Modifier --}}
                                            @if (($ligne->noteNormaleModel && !$ligne->noteNormaleModel->validee) || ($ligne->noteRattrapageModel && !$ligne->noteRattrapageModel->validee))
                                                <button type="button"
                                                    class="btn-action btn-edit"
                                                    title="Modifier"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modal-edit-{{ $modalId }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            @endif

                                            {{-- Supprimer --}}
                                            @if (($ligne->noteNormaleModel && !$ligne->noteNormaleModel->validee) || ($ligne->noteRattrapageModel && !$ligne->noteRattrapageModel->validee))
                                                <button type="button"
                                                    class="btn-action btn-delete"
                                                    title="Supprimer"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modal-delete-{{ $modalId }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($notes instanceof \Illuminate\Pagination\AbstractPaginator && $notes->isNotEmpty())
                    <div style="display:flex;justify-content:space-between;align-items:center;
                                padding:12px 20px;border-top:1px solid rgba(255,255,255,0.06)">
                        <small style="color:#64748b">
                            Affichage de <strong style="color:#e2e8f0">{{ $notes->firstItem() }}</strong>
                            à <strong style="color:#e2e8f0">{{ $notes->lastItem() }}</strong>
                            sur <strong style="color:#e2e8f0">{{ $notes->total() }}</strong>
                        </small>
                        {{ $notes->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        @endif

    </div>

    {{-- ══ MODALS ══ --}}
    @foreach ($lignes as $ligne)
        @php
            $modalId = 'modal-' . ($ligne->etudiant?->id ?? 0)
                . '-' . ($ligne->matiere?->id ?? 0)
                . '-' . str_replace('-', '', $ligne->annee_academique ?? '');

            $noteFinaleM  = $ligne->noteFinale;
            $reussieM     = ($noteFinaleM ?? 0) >= 10;
            $estRattraM   = $ligne->sourceFinale === 'rattrapage';

            $noteRetenueM = $estRattraM
                ? $ligne->noteRattrapageModel
                : $ligne->noteNormaleModel;

            $appreciationM = $estRattraM
                ? ($ligne->rattrapage?->appreciation ?? $ligne->normale?->appreciation ?? null)
                : ($ligne->normale?->appreciation ?? null);
        @endphp

        {{-- ══ MODAL VOIR ══ --}}
        <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content"
                    style="background:#1e2235;border:1px solid rgba(255,255,255,0.08);border-radius:16px;color:#e2e8f0">
                    <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.08);padding:20px 24px">
                        <div style="display:flex;align-items:center;gap:12px">
                            <div class="student-avatar" style="width:42px;height:42px;font-size:0.9rem">
                                {{ strtoupper(substr($ligne->etudiant?->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($ligne->etudiant?->nom ?? '', 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:1rem">
                                    {{ $ligne->etudiant?->prenom }} {{ $ligne->etudiant?->nom }}
                                    <span style="color:#94a3b8;font-weight:400;font-size:0.85rem;margin-left:6px">
                                        {{ $ligne->etudiant?->matricule ?? '' }}
                                    </span>
                                </div>
                                <div style="color:#818cf8;font-size:0.85rem;margin-top:2px">
                                    {{ $ligne->matiere?->nom ?? '—' }}
                                    @if($ligne->matiere?->code)
                                        <span style="color:#64748b;margin-left:4px">· {{ $ligne->matiere->code }}</span>
                                    @endif
                                    <span style="color:#64748b;margin-left:4px">· {{ $ligne->annee_academique }}</span>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" style="padding:24px">
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
                            {{-- Session normale --}}
                            <div style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:12px;padding:18px">
                                <div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:.08em;color:#64748b;margin-bottom:12px">Session normale</div>
                                @if ($ligne->normale)
                                    <div style="font-size:2rem;font-weight:700;margin-bottom:8px"
                                        class="{{ ($ligne->normale->note ?? 0) >= 10 ? 'note-ok' : 'note-fail' }}">
                                        {{ number_format($ligne->normale->note, 2) }}
                                        <span style="font-size:1rem;font-weight:400;color:#64748b">/20</span>
                                    </div>
                                    @if($ligne->normale->appreciation)
                                        <div style="font-size:0.82rem;color:#94a3b8;font-style:italic;margin-bottom:8px">{{ $ligne->normale->appreciation }}</div>
                                    @endif
                                    <div style="margin-top:10px">
                                        @if($ligne->normale->validee)
                                            <span class="status-valide"><i class="bi bi-lock-fill me-1"></i>Validée</span>
                                        @else
                                            <span class="status-attente">En cours</span>
                                        @endif
                                    </div>
                                @else
                                    <div style="color:#475569;font-size:1.5rem;font-weight:600">—</div>
                                    <div style="color:#475569;font-size:0.8rem;margin-top:6px">Non saisie</div>
                                @endif
                            </div>
                            {{-- Session rattrapage --}}
                            <div style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.07);border-radius:12px;padding:18px">
                                <div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:.08em;color:#64748b;margin-bottom:12px">Session rattrapage</div>
                                @if ($ligne->rattrapage)
                                    <div style="font-size:2rem;font-weight:700;margin-bottom:8px"
                                        class="{{ ($ligne->rattrapage->note ?? 0) >= 10 ? 'note-ok' : 'note-fail' }}">
                                        {{ number_format($ligne->rattrapage->note, 2) }}
                                        <span style="font-size:1rem;font-weight:400;color:#64748b">/20</span>
                                    </div>
                                    @if($ligne->rattrapage->appreciation)
                                        <div style="font-size:0.82rem;color:#94a3b8;font-style:italic;margin-bottom:8px">{{ $ligne->rattrapage->appreciation }}</div>
                                    @endif
                                    <div style="margin-top:10px">
                                        @if($ligne->rattrapage->validee)
                                            <span class="status-valide"><i class="bi bi-lock-fill me-1"></i>Validée</span>
                                        @else
                                            <span class="status-attente">En cours</span>
                                        @endif
                                    </div>
                                @else
                                    <div style="color:#475569;font-size:1.5rem;font-weight:600">—</div>
                                    <div style="color:#475569;font-size:0.8rem;margin-top:6px">Non saisie</div>
                                @endif
                            </div>
                        </div>
                        {{-- Note finale --}}
                        <div style="background:rgba(99,102,241,0.08);border:1px solid rgba(99,102,241,0.2);border-radius:12px;padding:16px 20px;display:flex;align-items:center;justify-content:space-between">
                            <div>
                                <div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:.08em;color:#818cf8;margin-bottom:4px">
                                    Note finale retenue
                                    @if($estRattraM)
                                        <span style="background:rgba(251,191,36,0.15);color:#fbbf24;font-size:0.7rem;padding:1px 7px;border-radius:999px;margin-left:6px">Rattrapage</span>
                                    @endif
                                </div>
                                @if($noteFinaleM !== null)
                                    <div style="font-size:1.8rem;font-weight:700" class="{{ $reussieM ? 'note-ok' : 'note-fail' }}">
                                        {{ number_format($noteFinaleM, 2) }}/20
                                    </div>
                                    @if($appreciationM)
                                        <div style="font-size:0.82rem;color:#94a3b8;font-style:italic;margin-top:2px">{{ $appreciationM }}</div>
                                    @endif
                                @else
                                    <div style="color:#475569;font-size:1.4rem">—</div>
                                @endif
                            </div>
                            <div style="text-align:right">
                                @if($noteFinaleM !== null)
                                    @if($reussieM)
                                        <span class="status-valide" style="font-size:0.9rem;padding:6px 14px"><i class="bi bi-check-lg me-1"></i>Validé</span>
                                    @else
                                        <span class="status-rejete" style="font-size:0.9rem;padding:6px 14px"><i class="bi bi-x-lg me-1"></i>Non validé</span>
                                    @endif
                                @endif
                                <div style="margin-top:8px">
                                    @if($noteRetenueM?->validee)
                                        <span class="status-valide"><i class="bi bi-lock-fill me-1"></i>Note verrouillée</span>
                                    @else
                                        <span class="status-attente">Note en cours</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top:1px solid rgba(255,255,255,0.08);padding:16px 24px">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══ MODAL MODIFIER ══ --}}
        @if (($ligne->noteNormaleModel && !$ligne->noteNormaleModel->validee) || ($ligne->noteRattrapageModel && !$ligne->noteRattrapageModel->validee))
        <div class="modal fade" id="modal-edit-{{ $modalId }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="background:#1e2235;border:1px solid rgba(255,255,255,0.08);border-radius:16px;color:#e2e8f0">
                    <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.08);padding:18px 24px">
                        <div>
                            <div style="font-weight:600;font-size:0.95rem"><i class="bi bi-pencil me-2" style="color:#818cf8"></i>Modifier une note</div>
                            <div style="color:#64748b;font-size:0.82rem;margin-top:2px">{{ $ligne->matiere?->nom ?? '—' }} · {{ $ligne->etudiant?->prenom }} {{ $ligne->etudiant?->nom }}</div>
                        </div>
                        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" style="padding:20px 24px">
                        <p style="color:#94a3b8;font-size:0.85rem;margin-bottom:16px">Quelle note souhaitez-vous modifier ?</p>
                        <div style="display:flex;flex-direction:column;gap:10px">
                            @if ($ligne->noteNormaleModel && !$ligne->noteNormaleModel->validee)
                                <a href="{{ route('notes.edit', $ligne->noteNormaleModel) }}"
                                    style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-radius:10px;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);color:#e2e8f0;text-decoration:none"
                                    onmouseover="this.style.background='rgba(99,102,241,0.1)'" onmouseout="this.style.background='rgba(255,255,255,0.03)'">
                                    <div>
                                        <div style="font-weight:500;margin-bottom:2px">Session normale</div>
                                        <div style="font-size:0.8rem;color:#64748b">Note actuelle : <span class="{{ ($ligne->normale?->note ?? 0) >= 10 ? 'note-ok' : 'note-fail' }}" style="font-weight:600">{{ $ligne->normale ? number_format($ligne->normale->note, 2) : '—' }}</span></div>
                                    </div>
                                    <i class="bi bi-arrow-right" style="color:#818cf8"></i>
                                </a>
                            @else
                                <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-radius:10px;background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.05);opacity:0.45;cursor:not-allowed">
                                    <div>
                                        <div style="font-weight:500;margin-bottom:2px">Session normale</div>
                                        <div style="font-size:0.8rem;color:#64748b">@if(!$ligne->noteNormaleModel) Non saisie @else <i class="bi bi-lock-fill"></i> Verrouillée @endif</div>
                                    </div>
                                </div>
                            @endif
                            @if ($ligne->noteRattrapageModel && !$ligne->noteRattrapageModel->validee)
                                <a href="{{ route('notes.edit', $ligne->noteRattrapageModel) }}"
                                    style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-radius:10px;background:rgba(255,255,255,0.03);border:1px solid rgba(251,191,36,0.15);color:#e2e8f0;text-decoration:none"
                                    onmouseover="this.style.background='rgba(251,191,36,0.08)'" onmouseout="this.style.background='rgba(255,255,255,0.03)'">
                                    <div>
                                        <div style="font-weight:500;margin-bottom:2px">Session rattrapage <span style="background:rgba(251,191,36,0.15);color:#fbbf24;font-size:0.7rem;padding:1px 7px;border-radius:999px;margin-left:6px">R</span></div>
                                        <div style="font-size:0.8rem;color:#64748b">Note actuelle : <span class="{{ ($ligne->rattrapage?->note ?? 0) >= 10 ? 'note-ok' : 'note-fail' }}" style="font-weight:600">{{ $ligne->rattrapage ? number_format($ligne->rattrapage->note, 2) : '—' }}</span></div>
                                    </div>
                                    <i class="bi bi-arrow-right" style="color:#fbbf24"></i>
                                </a>
                            @else
                                <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-radius:10px;background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.05);opacity:0.45;cursor:not-allowed">
                                    <div>
                                        <div style="font-weight:500;margin-bottom:2px">Session rattrapage</div>
                                        <div style="font-size:0.8rem;color:#64748b">@if(!$ligne->noteRattrapageModel) Non saisie @else <i class="bi bi-lock-fill"></i> Verrouillée @endif</div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top:1px solid rgba(255,255,255,0.08);padding:14px 24px">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Annuler</button>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- ══ MODAL SUPPRIMER ══ --}}
        @if (($ligne->noteNormaleModel && !$ligne->noteNormaleModel->validee) || ($ligne->noteRattrapageModel && !$ligne->noteRattrapageModel->validee))
        <div class="modal fade" id="modal-delete-{{ $modalId }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="background:#1e2235;border:1px solid rgba(239,68,68,0.2);border-radius:16px;color:#e2e8f0">
                    <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.08);padding:18px 24px">
                        <div>
                            <div style="font-weight:600;font-size:0.95rem"><i class="bi bi-trash me-2" style="color:#f87171"></i>Supprimer une note</div>
                            <div style="color:#64748b;font-size:0.82rem;margin-top:2px">{{ $ligne->matiere?->nom ?? '—' }} · {{ $ligne->etudiant?->prenom }} {{ $ligne->etudiant?->nom }}</div>
                        </div>
                        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" style="padding:20px 24px">
                        <p style="color:#94a3b8;font-size:0.85rem;margin-bottom:16px">Quelle note souhaitez-vous supprimer ? Cette action est irréversible.</p>
                        <div style="display:flex;flex-direction:column;gap:10px">
                            @if ($ligne->noteNormaleModel && !$ligne->noteNormaleModel->validee)
                                @can('delete', $ligne->noteNormaleModel)
                                <form action="{{ route('notes.destroy', $ligne->noteNormaleModel) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Confirmer la suppression de la note normale ?')"
                                        style="width:100%;display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-radius:10px;cursor:pointer;background:rgba(239,68,68,0.05);border:1px solid rgba(239,68,68,0.2);color:#e2e8f0;text-align:left"
                                        onmouseover="this.style.background='rgba(239,68,68,0.12)'" onmouseout="this.style.background='rgba(239,68,68,0.05)'">
                                        <div>
                                            <div style="font-weight:500;margin-bottom:2px">Session normale</div>
                                            <div style="font-size:0.8rem;color:#94a3b8">Note : <span class="{{ ($ligne->normale?->note ?? 0) >= 10 ? 'note-ok' : 'note-fail' }}" style="font-weight:600">{{ $ligne->normale ? number_format($ligne->normale->note, 2) : '—' }}</span></div>
                                        </div>
                                        <i class="bi bi-trash" style="color:#f87171"></i>
                                    </button>
                                </form>
                                @endcan
                            @else
                                <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-radius:10px;background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.05);opacity:0.45;cursor:not-allowed">
                                    <div>
                                        <div style="font-weight:500;margin-bottom:2px">Session normale</div>
                                        <div style="font-size:0.8rem;color:#64748b">@if(!$ligne->noteNormaleModel) Non saisie @else <i class="bi bi-lock-fill"></i> Verrouillée @endif</div>
                                    </div>
                                </div>
                            @endif
                            @if ($ligne->noteRattrapageModel && !$ligne->noteRattrapageModel->validee)
                                @can('delete', $ligne->noteRattrapageModel)
                                <form action="{{ route('notes.destroy', $ligne->noteRattrapageModel) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Confirmer la suppression de la note de rattrapage ?')"
                                        style="width:100%;display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-radius:10px;cursor:pointer;background:rgba(251,191,36,0.05);border:1px solid rgba(251,191,36,0.2);color:#e2e8f0;text-align:left"
                                        onmouseover="this.style.background='rgba(251,191,36,0.12)'" onmouseout="this.style.background='rgba(251,191,36,0.05)'">
                                        <div>
                                            <div style="font-weight:500;margin-bottom:2px">Session rattrapage <span style="background:rgba(251,191,36,0.15);color:#fbbf24;font-size:0.7rem;padding:1px 7px;border-radius:999px;margin-left:6px">R</span></div>
                                            <div style="font-size:0.8rem;color:#94a3b8">Note : <span class="{{ ($ligne->rattrapage?->note ?? 0) >= 10 ? 'note-ok' : 'note-fail' }}" style="font-weight:600">{{ $ligne->rattrapage ? number_format($ligne->rattrapage->note, 2) : '—' }}</span></div>
                                        </div>
                                        <i class="bi bi-trash" style="color:#fbbf24"></i>
                                    </button>
                                </form>
                                @endcan
                            @else
                                <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-radius:10px;background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.05);opacity:0.45;cursor:not-allowed">
                                    <div>
                                        <div style="font-weight:500;margin-bottom:2px">Session rattrapage</div>
                                        <div style="font-size:0.8rem;color:#64748b">@if(!$ligne->noteRattrapageModel) Non saisie @else <i class="bi bi-lock-fill"></i> Verrouillée @endif</div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top:1px solid rgba(255,255,255,0.08);padding:14px 24px">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Annuler</button>
                    </div>
                </div>
            </div>
        </div>
        @endif

    @endforeach

</div>
@endsection
