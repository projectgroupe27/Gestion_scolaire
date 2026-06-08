@extends('layouts.app')

@section('title', 'Profil — ' . $etudiant->prenom . ' ' . $etudiant->nom)

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="page-wrapper">

        {{-- En-tête --}}
        <div class="page-header">
            <a href="{{ route('etudiants.index') }}" class="back-btn">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1><i class="fa fa-user-graduate me-2" style="color:#6366f1"></i>Profil étudiant</h1>
                <p>Informations complètes et historique académique</p>
            </div>
            <div class="d-flex gap-2 ms-auto">
                @can('update', $etudiant)
                    <a href="{{ route('etudiants.edit', $etudiant) }}" class="btn-submit" style="text-decoration:none">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                @endcan
                @can('voirReleve', $etudiant)
                    <a href="{{ route('etudiants.releve', $etudiant) }}" class="btn-submit"
                        style="text-decoration:none;background:rgba(52,211,153,0.15);color:#34d399;border:1px solid rgba(52,211,153,0.3)">
                        <i class="bi bi-file-earmark-pdf"></i> Relevé PDF
                    </a>
                @endcan
            </div>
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

        {{-- Carte identité --}}
        <div class="table-card" style="margin-bottom:20px">
            <div style="display:flex;align-items:center;gap:24px;padding:24px;flex-wrap:wrap">

                {{-- Avatar --}}
                <div
                    style="width:90px;height:90px;border-radius:50%;
                        background:linear-gradient(135deg,#6366f1,#818cf8);
                        display:flex;align-items:center;justify-content:center;
                        font-size:2rem;font-weight:700;color:#fff;flex-shrink:0">
                    {{ strtoupper(substr($etudiant->prenom, 0, 1)) }}{{ strtoupper(substr($etudiant->nom, 0, 1)) }}
                </div>

                {{-- Infos principales --}}
                <div style="flex:1;min-width:200px">
                    <div style="font-size:1.4rem;font-weight:700;color:#e2e8f0">
                        {{ $etudiant->prenom }} {{ $etudiant->nom }}
                    </div>
                    <div style="color:#64748b;font-size:0.85rem;margin-top:4px">
                        <i class="bi bi-envelope me-1"></i>{{ $etudiant->user?->email ?? '—' }}
                    </div>
                    @if ($etudiant->telephone)
                        <div style="color:#64748b;font-size:0.85rem;margin-top:2px">
                            <i class="bi bi-telephone me-1"></i>{{ $etudiant->telephone }}
                        </div>
                    @endif
                </div>

                {{-- Matricule + Statut --}}
                <div style="display:flex;flex-direction:column;align-items:flex-end;gap:8px">
                    <span class="badge-niveau" style="font-size:0.95rem;padding:8px 16px">
                        {{ $etudiant->matricule ?? 'Sans matricule' }}
                    </span>
                    @php
                        $statut = $etudiant->inscriptionActive?->statut ?? 'non_inscrit';
                        $classes = [
                            'valide' => 'status-valide',
                            'en_attente' => 'status-attente',
                            'rejete' => 'status-rejete',
                            'non_inscrit' => 'status-attente',
                        ];
                        $labels = [
                            'valide' => 'Inscription validée',
                            'en_attente' => 'En attente',
                            'rejete' => 'Rejetée',
                            'non_inscrit' => 'Non inscrit',
                        ];
                    @endphp
                    <span class="{{ $classes[$statut] ?? 'status-attente' }}">
                        {{ $labels[$statut] ?? 'Non inscrit' }}
                    </span>
                </div>

            </div>

            {{-- Infos secondaires --}}
            <div
                style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
                    gap:16px;padding:0 24px 24px;border-top:1px solid rgba(255,255,255,0.06);padding-top:20px">
                <div>
                    <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Sexe</div>
                    <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                        {{ $etudiant->sexe === 'M' ? 'Masculin' : 'Féminin' }}
                    </div>
                </div>
                <div>
                    <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Date de
                        naissance</div>
                    <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                        {{ $etudiant->date_naissance?->format('d/m/Y') ?? '—' }}
                    </div>
                </div>
                <div>
                    <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Lieu de
                        naissance</div>
                    <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                        {{ $etudiant->lieu_naissance ?? '—' }}
                    </div>
                </div>
                <div>
                    <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Résidence
                    </div>
                    <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                        {{ $etudiant->residence_actuelle ?? '—' }}
                    </div>
                </div>
                <div>
                    <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Nationalité
                    </div>
                    <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                        {{ $etudiant->nationalite ?? '—' }}
                    </div>
                </div>
                <div>
                    <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Inscrit le
                    </div>
                    <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                        {{ $etudiant->created_at->format('d/m/Y') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Inscriptions --}}
        <div class="table-card" style="margin-bottom:20px">
            <div style="padding:16px 20px;border-bottom:1px solid rgba(255,255,255,0.06)">
                <h2 style="font-size:1rem;font-weight:600;color:#e2e8f0;margin:0">
                    <i class="bi bi-journal-bookmark me-2" style="color:#6366f1"></i>Historique des inscriptions
                </h2>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Filière</th>
                            <th>Niveau</th>
                            <th>Année académique</th>
                            <th class="text-center">Statut</th>
                            <th class="text-center">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($etudiant->inscriptions->sortByDesc('annee_academique') as $inscription)
                            <tr>
                                <td>
                                    <div class="student-name" style="font-size:0.88rem">
                                        {{ optional($inscription->filiere)->nom ?? '—' }}
                                    </div>
                                </td>
                                <td><span class="badge-niveau">{{ $inscription->niveau ?? '—' }}</span></td>
                                <td style="color:#94a3b8">{{ $inscription->annee_academique }}</td>
                                <td class="text-center">
                                    @php
                                        $sc = match ($inscription->statut) {
                                            'valide' => 'status-valide',
                                            'en_attente' => 'status-attente',
                                            'rejete' => 'status-rejete',
                                            default => 'status-attente',
                                        };
                                        $sl = match ($inscription->statut) {
                                            'valide' => 'Validée',
                                            'en_attente' => 'En attente',
                                            'rejete' => 'Rejetée',
                                            default => '—',
                                        };
                                    @endphp
                                    <span class="{{ $sc }}">{{ $sl }}</span>
                                </td>
                                <td class="text-center" style="color:#64748b;font-size:0.85rem">
                                    {{ $inscription->date_inscription?->format('d/m/Y') ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state" style="padding:30px">
                                        <i class="bi bi-journal-x"></i>
                                        <p>Aucune inscription trouvée</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Notes par année --}}
        @forelse($notesParAnnee as $annee => $notes)
            <div class="table-card" style="margin-bottom:20px">
                <div
                    style="padding:16px 20px;border-bottom:1px solid rgba(255,255,255,0.06);
                    display:flex;justify-content:space-between;align-items:center">
                    <h2 style="font-size:1rem;font-weight:600;color:#e2e8f0;margin:0">
                        <i class="bi bi-clipboard-data me-2" style="color:#6366f1"></i>
                        Notes — {{ $annee }}
                    </h2>
                    @if (isset($moyennesParAnnee[$annee]))
                        <div style="display:flex;align-items:center;gap:12px">
                            <span style="color:#64748b;font-size:0.85rem">Moyenne générale :</span>
                            @php $moy = $moyennesParAnnee[$annee]; @endphp
                            <span
                                style="font-size:1.1rem;font-weight:700;
                             color:{{ $moy >= 10 ? '#34d399' : '#f87171' }}">
                                {{ number_format($moy, 2) }}/20
                            </span>
                        </div>
                    @endif
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Matière</th>
                                <th class="text-center">Crédits</th>
                                <th class="text-center">Session</th>
                                <th class="text-center">Note /20</th>
                                <th class="text-center">Appréciation</th>
                                <th class="text-center">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($notes->sortBy('matiere.nom') as $note)
                                @php
                                    $noteVal = $note?->note;
                                @endphp <tr>
                                    <td>
                                        <div class="student-name" style="font-size:0.88rem">
                                            {{ $note->matiere?->nom ?? '—' }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge-niveau">{{ $note->matiere?->credit ?? '—' }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            style="font-size:0.78rem;color:#94a3b8;
                                         background:rgba(148,163,184,0.1);
                                         padding:3px 10px;border-radius:20px">
                                            {{ ucfirst($note->session) }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        @if ($noteVal !== null)
                                            <span class="{{ $noteVal >= 10 ? 'note-ok' : 'note-fail' }}"
                                                style="font-size:1rem;font-weight:700">
                                                {{ number_format($noteVal, 2) }}
                                            </span>
                                        @else
                                            <span style="color:#475569">—</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <span style="font-size:0.78rem;color:#94a3b8">
                                            {{ $note->appreciation ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if ($noteVal !== null)
                                            @if ($noteVal >= 10)
                                                <span class="status-valide"><i class="bi bi-check-lg"></i> Validée</span>
                                            @else
                                                <span class="status-rejete"><i class="bi bi-x-lg"></i> Non validée</span>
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
        @empty
            <div class="empty-state">
                <i class="bi bi-clipboard-x"></i>
                <p>Aucune note disponible</p>
                <small>Les notes apparaîtront ici après la saisie</small>
            </div>
        @endforelse

    </div>
@endsection
