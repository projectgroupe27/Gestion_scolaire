@extends('layouts.app')

@section('title', 'Profil — ' . $enseignant->nom_complet)

@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-wrapper">

    {{-- En-tête --}}
    <div class="page-header">
        <a href="{{ route('enseignants.index') }}" class="back-btn">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1><i class="fa fa-chalkboard-teacher me-2" style="color:#6366f1"></i>Profil enseignant</h1>
            <p>{{ $enseignant->nom_complet }}</p>
        </div>
        @can('update', $enseignant)
        <a href="{{ route('enseignants.edit', $enseignant) }}" class="btn-submit ms-auto" style="text-decoration:none">
            <i class="bi bi-pencil"></i> Modifier
        </a>
        @endcan
    </div>

    {{-- Alertes --}}
    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif

    {{-- Carte identité --}}
    <div class="table-card" style="margin-bottom:20px">
        <div style="display:flex;align-items:center;gap:24px;padding:24px;flex-wrap:wrap">

            {{-- Avatar --}}
            <div style="width:90px;height:90px;border-radius:50%;
                        background:linear-gradient(135deg,#818cf8,#6366f1);
                        display:flex;align-items:center;justify-content:center;
                        font-size:2rem;font-weight:700;color:#fff;flex-shrink:0">
                {{ strtoupper(substr($enseignant->prenom, 0, 1)) }}{{ strtoupper(substr($enseignant->nom, 0, 1)) }}
            </div>

            {{-- Infos --}}
            <div style="flex:1;min-width:200px">
                <div style="font-size:1.4rem;font-weight:700;color:#e2e8f0">
                    {{ $enseignant->nom_complet }}
                </div>
                <div style="color:#64748b;font-size:0.85rem;margin-top:4px">
                    <i class="bi bi-envelope me-1"></i>{{ $enseignant->email }}
                </div>
                @if($enseignant->telephone)
                <div style="color:#64748b;font-size:0.85rem;margin-top:2px">
                    <i class="bi bi-telephone me-1"></i>{{ $enseignant->telephone }}
                </div>
                @endif
                <div style="margin-top:8px">
                    @php
                        $gradeConfig = match($enseignant->grade_enseignant) {
                            'Professeur' => ['color' => '#f87171', 'bg' => 'rgba(248,113,113,0.1)'],
                            'Docteur'    => ['color' => '#818cf8', 'bg' => 'rgba(129,140,248,0.1)'],
                            default      => ['color' => '#34d399', 'bg' => 'rgba(52,211,153,0.1)'],
                        };
                    @endphp
                    <span style="background:{{ $gradeConfig['bg'] }};color:{{ $gradeConfig['color'] }};
                                 padding:4px 12px;border-radius:20px;font-size:0.78rem;font-weight:600">
                        {{ $enseignant->grade_enseignant ?? '—' }}
                    </span>
                </div>
            </div>

        </div>

        {{-- Infos secondaires --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
                    gap:16px;padding:20px 24px;border-top:1px solid rgba(255,255,255,0.06)">
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Sexe</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $enseignant->sexe === 'M' ? 'Masculin' : 'Féminin' }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Département</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ optional($enseignant->departement)->nom ?? '—' }}
                </div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Année en cours</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">{{ $annee }}</div>
            </div>
            <div>
                <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.05em">Total matières</div>
                <div style="color:#e2e8f0;font-size:0.9rem;margin-top:4px">
                    {{ $enseignant->matieres->count() }}
                </div>
            </div>
        </div>
    </div>

    {{-- Matières & Stats --}}
    <div class="table-card">
        <div style="padding:16px 20px;border-bottom:1px solid rgba(255,255,255,0.06)">
            <h2 style="font-size:1rem;font-weight:600;color:#e2e8f0;margin:0">
                <i class="fa fa-book me-2" style="color:#6366f1"></i>
                Matières enseignées — {{ $annee }}
            </h2>
        </div>

        @if($statsParMatiere->isEmpty())
            <div class="empty-state" style="padding:40px">
                <i class="fa fa-book"></i>
                <p>Aucune matière assignée</p>
            </div>
        @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Matière</th>
                        <th>Filière</th>
                        <th class="text-center">Étudiants</th>
                        <th class="text-center">Moyenne</th>
                        <th class="text-center">Taux réussite</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($statsParMatiere as $stat)
                    <tr>
                        <td>
                            <div class="student-name">{{ $stat['matiere']->nom }}</div>
                            <div style="font-size:0.75rem;color:#64748b;margin-top:2px">
                                <span class="badge-niveau">{{ $stat['matiere']->code }}</span>
                            </div>
                        </td>
                        <td style="color:#94a3b8;font-size:0.85rem">
                            {{ optional($stat['matiere']->filiere)->nom ?? '—' }}
                        </td>
                        <td class="text-center">
                            <span class="badge-niveau">{{ $stat['total'] }}</span>
                        </td>
                        <td class="text-center">
                            @if($stat['moyenne'] !== null)
                                <span style="font-weight:700;
                                             color:{{ $stat['moyenne'] >= 10 ? '#34d399' : '#f87171' }}">
                                    {{ number_format($stat['moyenne'], 2) }}/20
                                </span>
                            @else
                                <span style="color:#475569">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($stat['taux_reussite'] !== null)
                                <span style="font-weight:600;
                                             color:{{ $stat['taux_reussite'] >= 50 ? '#34d399' : '#f87171' }}">
                                    {{ $stat['taux_reussite'] }}%
                                </span>
                            @else
                                <span style="color:#475569">—</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('matieres.show', $stat['matiere']) }}"
                                   class="btn-action btn-voir" title="Voir la matière">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('notes.saisie', $stat['matiere']) }}"
                                   class="btn-action btn-edit" title="Saisir les notes"
                                   style="color:#818cf8;border-color:rgba(129,140,248,0.3)">
                                    <i class="fa fa-pen"></i>
                                </a>
                            </div>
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