@extends('layouts.app')

@section('title', 'Saisie des notes')

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/notes.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="page-wrapper">

        {{-- En-tête --}}
        <div class="page-header">
            <a href="{{ route('notes.choisir-matiere', [$filiere->entite_id ?? 1, $filiere]) }}" class="back-btn">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1><i class="fa fa-pen me-2" style="color:#6366f1"></i>{{ $matiere->nom }}</h1>
                <p>
                    {{ optional($filiere)->nom ?? '—' }}
                    @if ($matiere->semestre)
                        · {{ $matiere->semestre->nom }}
                    @endif
                    · {{ $matiere->credit }} crédit(s)
                </p>
            </div>
        </div>

        {{-- Fil d'Ariane --}}
        <div class="breadcrumb-steps">
            <a href="{{ route('notes.choisir-entite') }}" class="step done">
                <i class="bi bi-building"></i> Entité
            </a>
            <i class="bi bi-chevron-right step-sep"></i>
            <span class="step done"><i class="fa fa-book-open"></i> Filière</span>
            <i class="bi bi-chevron-right step-sep"></i>
            <span class="step done"><i class="fa fa-book"></i> Matière</span>
            <i class="bi bi-chevron-right step-sep"></i>
            <span class="step active"><i class="fa fa-pen"></i> Saisie</span>
        </div>

        {{-- Alertes --}}
        @if (session('success'))
            <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if (session('warning'))
            <div class="alert-warning-msg"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('warning') }}</div>
        @endif
        @if (session('error'))
            <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
        @endif
        @if ($notesValidees)
            <div class="alert-warning-msg">
                <i class="bi bi-lock-fill"></i>
                Les notes de cette session sont validées et ne peuvent plus être modifiées.
            </div>
        @endif
        {{-- Filtre session / année / semestre --}}
        <div class="filter-card" style="margin-bottom:20px">
            <form method="GET" class="filter-form" action="{{ route('notes.saisie', $matiere) }}">
                <div class="filter-grid">
                    <div class="filter-group">
                        <label>Année académique</label>
                        <input type="text" name="annee" class="form-control" value="{{ $anneeAcademique }}"
                            placeholder="ex: 2025-2026">
                    </div>
                    <div class="filter-group">
                        <label>Session</label>
                        <select name="session" class="form-select">
                            <option value="normale" {{ $session === 'normale' ? 'selected' : '' }}>
                                Normale
                            </option>
                            <option value="rattrapage" {{ $session === 'rattrapage' ? 'selected' : '' }}>
                                Rattrapage
                            </option>
                        </select>
                    </div>
                    @if ($semestres->isNotEmpty())
                        <div class="filter-group">
                            <label>Semestre</label>
                            <select name="semestre_id" class="form-select">
                                <option value="">Tous</option>
                                @foreach ($semestres as $sem)
                                    <option value="{{ $sem->id }}" {{ $semestreId == $sem->id ? 'selected' : '' }}>
                                        {{ $sem->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="filter-group" style="justify-content:flex-end;flex-direction:row;align-items:flex-end">
                        <button type="submit" class="btn-submit">
                            <i class="fa fa-filter"></i> Appliquer
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Contenu --}}
        @if ($etudiants->isEmpty())
            <div class="empty-state">
                <i class="fa fa-user-graduate"></i>
                <p>Aucun étudiant trouvé pour cette matière</p>
                <small>Vérifiez les inscriptions pour cette filière et cette année</small>
            </div>
        @else
            {{-- ── FORMULAIRE SAISIE ── --}}
            <form action="{{ route('notes.enregistrer', $matiere) }}" method="POST" id="formSaisie">
                @csrf
                <input type="hidden" name="annee_academique" value="{{ $anneeAcademique }}">
                <input type="hidden" name="session" value="{{ $session }}">
                <input type="hidden" name="semestre_id" value="{{ $semestreId }}">

                <div class="table-card">

                    {{-- Header --}}
                    <div class="saisie-header">
                        <div>
                            <span style="color:#94a3b8;font-size:0.85rem">
                                {{ $etudiants->count() }} étudiant(s) —
                                Session <strong style="color:#e2e8f0">{{ ucfirst($session) }}</strong> —
                                Année <strong style="color:#e2e8f0">{{ $anneeAcademique }}</strong>
                            </span>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" onclick="remplirTout()" class="btn-action btn-voir"
                                style="width:auto;padding:6px 12px;font-size:0.78rem;gap:4px">
                                <i class="bi bi-lightning"></i> Remplir tout
                            </button>
                            <button type="submit" class="btn-submit" style="padding:8px 20px">
                                <i class="bi bi-floppy"></i> Enregistrer
                            </button>
                        </div>
                    </div>

                    {{-- Tableau --}}
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th style="width:50px">#</th>
                                    <th>Étudiant</th>
                                    <th>Matricule</th>
                                    @if ($session === 'rattrapage')
                                        <th class="text-center">Note normale</th>
                                    @endif
                                    <th class="text-center" style="width:160px">Note
                                        {{ $session === 'rattrapage' ? 'rattrapage' : '' }} /20</th>
                                    <th class="text-center">Note actuelle</th>
                                    <th class="text-center">Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($etudiants as $i => $etudiant)
                                    @php
                                        $noteExistante = $etudiant->notes->first();
                                        $noteVal = $noteExistante?->note ?? null;
                                        $noteNormaleVal = $etudiant->notesNormales->first()?->note ?? null;
                                    @endphp
                                    <tr class="{{ $noteVal !== null && $noteVal >= 10 ? 'row-success' : '' }}">
                                        <td style="color:#475569">{{ $i + 1 }}</td>
                                        <td>
                                            <div class="student-cell">
                                                <div class="student-avatar">
                                                    {{ strtoupper(substr($etudiant->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($etudiant->nom ?? '', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="student-name">
                                                        {{ $etudiant->prenom }} {{ $etudiant->nom }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge-niveau">{{ $etudiant->matricule ?? '—' }}</span>
                                        </td>
                                        @if ($session === 'rattrapage')
                                            <td class="text-center">
                                                @if ($noteNormaleVal !== null)
                                                    <span class="{{ $noteNormaleVal >= 10 ? 'note-ok' : 'note-fail' }}">
                                                        {{ number_format($noteNormaleVal, 2) }}
                                                    </span>
                                                @else
                                                    <span style="color:#475569">Absent</span>
                                                @endif
                                            </td>
                                        @endif
                                        <td class="text-center">
                                            <input type="number" name="notes[{{ $etudiant->id }}]" class="note-input"
                                                value="{{ old("notes.{$etudiant->id}", $noteVal) }}" min="0"
                                                max="20" step="0.25" placeholder="—">
                                        </td>
                                        <td class="text-center">
                                            @if ($noteVal !== null)
                                                <span class="{{ $noteVal >= 10 ? 'note-ok' : 'note-fail' }}">
                                                    {{ number_format($noteVal, 2) }}
                                                </span>
                                            @else
                                                <span style="color:#475569">—</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($noteVal !== null)
                                                @if ($noteVal >= 10)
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

                    {{-- Footer saisie --}}
                    <div class="saisie-footer">
                        <a href="{{ route('notes.choisir-entite') }}" class="btn-cancel">
                            <i class="bi bi-x-lg"></i> Annuler
                        </a>
                        <button type="submit" class="btn-submit">
                            <i class="bi bi-floppy"></i> Enregistrer les notes
                        </button>
                    </div>

                </div>
            </form>
        @endif
        {{-- ── FORMULAIRE VALIDATION (séparé) ── --}}
        <form action="{{ route('notes.valider', $matiere) }}" method="POST" style="margin-top:12px">
            @csrf
            <input type="hidden" name="annee_academique" value="{{ $anneeAcademique }}">
            <input type="hidden" name="session" value="{{ $session }}">
            <input type="hidden" name="semestre_id" value="{{ $semestreId }}">

            <div style="display:flex;justify-content:flex-end;align-items:center;gap:12px">
                <span style="font-size:0.78rem;color:#64748b">
                    <i class="bi bi-info-circle me-1"></i>
                    La validation est <strong style="color:#f87171">irréversible</strong> —
                    les notes ne pourront plus être modifiées.
                </span>
                <button type="submit" class="btn-submit"
                    style="background:rgba(16,185,129,0.15);color:#34d399;
                           border:1px solid rgba(16,185,129,0.3);white-space:nowrap"
                    onclick="return confirm('Valider définitivement les notes de session {{ $session }} ?\n\nCette action est IRRÉVERSIBLE.')">
                    <i class="bi bi-lock-fill"></i> Valider définitivement
                </button>
            </div>
        </form>


    </div>
@endsection

@push('scripts')
    <script>
        // ── Remplir toutes les cases avec une même valeur ──
        function remplirTout() {
            const val = prompt('Note à attribuer à tous les étudiants (0-20) :');
            if (val === null || val === '') return;
            const note = parseFloat(val);
            if (isNaN(note) || note < 0 || note > 20) {
                alert('Note invalide. Entrez une valeur entre 0 et 20.');
                return;
            }
            document.querySelectorAll('.note-input').forEach(input => {
                input.value = note;
                // Déclencher la colorisation
                input.dispatchEvent(new Event('input'));
            });
        }

        // ── Coloriser les inputs en temps réel ──
        document.querySelectorAll('.note-input').forEach(input => {
            input.addEventListener('input', function() {
                const val = parseFloat(this.value);
                if (!isNaN(val) && this.value !== '') {
                    this.style.color = val >= 10 ? '#34d399' : '#f87171';
                    this.style.borderColor = val >= 10 ? 'rgba(16,185,129,0.4)' : 'rgba(239,68,68,0.4)';
                } else {
                    this.style.color = '';
                    this.style.borderColor = '';
                }
            });

            // Coloriser au chargement si valeur déjà présente
            if (input.value) input.dispatchEvent(new Event('input'));
        });
    </script>
@endpush
