@extends('layouts.app')

@section('title', 'Matière — ' . $matiere->nom)

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <a href="{{ route('matieres.index') }}" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1><i class="fa fa-book me-2" style="color:#6366f1"></i>{{ $matiere->nom }}</h1>
            <p>
                {{ optional($matiere->filiere)->nom ?? '—' }}
                @if($matiere->semestre) · {{ $matiere->semestre->nom }} @endif
                · {{ $matiere->credit }} crédit(s)
            </p>
        </div>
        <div class="d-flex gap-2 ms-auto">
            @can('update', $matiere)
            <a href="{{ route('matieres.edit', $matiere) }}" class="btn-submit" style="text-decoration:none">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            @endcan
            @can('create', \App\Models\Note::class)
            <a href="{{ route('notes.saisie', $matiere) }}" class="btn-submit"
               style="text-decoration:none;background:rgba(99,102,241,0.15);
                      color:#818cf8;border:1px solid rgba(99,102,241,0.3)">
                <i class="fa fa-pen"></i> Saisir les notes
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

    {{-- Infos matière --}}
    <div class="table-card" style="margin-bottom:20px">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
                    gap:16px;padding:24px">
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Code</div>
                <div style="margin-top:4px">
                    <span class="badge-niveau" style="font-size:0.9rem">{{ $matiere->code }}</span>
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Filière</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ optional($matiere->filiere)->nom ?? '—' }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Semestre</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ optional($matiere->semestre)->nom ?? '—' }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Crédits</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $matiere->credit }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Total notes</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $matiere->notes->count() }}
                </div>
            </div>
        </div>

        {{-- Enseignant --}}
        @if($matiere->enseignant)
        <div style="padding:16px 24px;border-top:1px solid rgba(255,255,255,0.06);
                    display:flex;align-items:center;gap:16px">
            <div style="width:45px;height:45px;border-radius:50%;
                        background:linear-gradient(135deg,#818cf8,#6366f1);
                        display:flex;align-items:center;justify-content:center;
                        font-size:1rem;font-weight:700;color:#fff;flex-shrink:0">
                {{ strtoupper(substr($matiere->enseignant->name ?? '?', 0, 1)) }}
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Enseignant</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:2px">
                    {{ $matiere->enseignant->name }}
                </div>
                <div style="color:#64748b;font-size:0.78rem">
                    {{ $matiere->enseignant->email }}
                </div>
            </div>
        </div>
        @else
        <div style="padding:16px 24px;border-top:1px solid rgba(255,255,255,0.06)">
            <span class="status-attente"><i class="bi bi-exclamation-circle me-1"></i>Aucun enseignant affecté</span>
        </div>
        @endif
    </div>

    {{-- Notes des étudiants --}}
    <div class="table-card">
        <div style="padding:16px 20px;border-bottom:1px solid rgba(255,255,255,0.06)">
            <h2 style="font-size:1rem;font-weight:600;color:#e2e8f0;margin:0">
                <i class="bi bi-clipboard-data me-2" style="color:#6366f1"></i>
                Notes des étudiants
            </h2>
        </div>

        @if($matiere->notes->isEmpty())
            <div class="empty-state" style="padding:40px">
                <i class="bi bi-clipboard-x"></i>
                <p>Aucune note saisie pour cette matière</p>
                @can('create', \App\Models\Note::class)
                    <a href="{{ route('notes.saisie', $matiere) }}" class="btn-submit mt-3">
                        <i class="fa fa-pen"></i> Saisir les notes
                    </a>
                @endcan
            </div>
        @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Matricule</th>
                        <th class="text-center">Session</th>
                        <th class="text-center">Année</th>
                        <th class="text-center">Note /20</th>
                        <th class="text-center">Appréciation</th>
                        <th class="text-center">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($matiere->notes->sortBy('etudiant.nom') as $note)
                    @php $noteVal = $note->attributes['note'] ?? null; @endphp
                    <tr>
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar">
                                    {{ strtoupper(substr($note->etudiant?->prenom ?? '?', 0, 1)) }}{{ strtoupper(substr($note->etudiant?->nom ?? '', 0, 1)) }}
                                </div>
                                <div class="student-name" style="font-size:0.88rem">
                                    {{ $note->etudiant?->prenom }} {{ $note->etudiant?->nom }}
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge-niveau">{{ $note->etudiant?->matricule ?? '—' }}</span>
                        </td>
                        <td class="text-center">
                            <span style="font-size:0.78rem;color:#94a3b8;
                                         background:rgba(148,163,184,0.1);
                                         padding:3px 10px;border-radius:20px">
                                {{ ucfirst($note->session) }}
                            </span>
                        </td>
                        <td class="text-center" style="color:#64748b;font-size:0.85rem">
                            {{ $note->annee_academique }}
                        </td>
                        <td class="text-center">
                            @if($noteVal !== null)
                                <span class="{{ $noteVal >= 10 ? 'note-ok' : 'note-fail' }}"
                                      style="font-size:1rem;font-weight:700">
                                    {{ number_format($noteVal, 2) }}
                                </span>
                            @else
                                <span style="color:#475569">—</span>
                            @endif
                        </td>
                        <td class="text-center" style="color:#64748b;font-size:0.82rem">
                            {{ $note->appreciation ?? '—' }}
                        </td>
                        <td class="text-center">
                            @if($noteVal !== null)
                                @if($noteVal >= 10)
                                    <span class="status-valide"><i class="bi bi-check-lg"></i> Admis</span>
                                @else
                                    <span class="status-rejete"><i class="bi bi-x-lg"></i> Ajourné</span>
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
        @endif
    </div>

</div>
@endsection