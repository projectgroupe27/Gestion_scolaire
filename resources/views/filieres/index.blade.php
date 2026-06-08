@extends('layouts.app')
@section('title', 'Filières')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="page-wrapper">
        <div class="page-header">
            <a href="{{ route('entites.index') }}" class="back-btn"><i class="bi bi-arrow-left"></i></a>
            <div>
                <h1><i class="fa fa-book-open me-2" style="color:#6366f1"></i>Filières</h1>
                <p>Gestion des filières académiques</p>
            </div>
            <a href="{{ route('filieres.create') }}" class="btn-submit ms-auto">
                <i class="bi bi-plus-lg"></i> Nouvelle filière
            </a>
        </div>
        @if (session('success'))
            <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if ($filieres->isEmpty())
            <div class="empty-state">
                <i class="fa fa-book-open"></i>
                <p>Aucune filière enregistrée</p>
            </div>
        @else
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Filière</th>
                                <th>Entité</th>
                                <th>Département</th>
                                <th class="text-center">Niveau</th>
                                <th class="text-center">Durée</th>
                                <th class="text-center">Crédits</th>
                                <th class="text-center">Matières</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($filieres as $filiere)
                                <tr>
                                    <td>
                                        <div class="student-name">{{ $filiere->nom }}</div>
                                    </td>
                                    <td>
                                        @if ($filiere->entite)
                                            <span class="badge-niveau">{{ $filiere->entite->sigle }}</span>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ optional($filiere->departement)->nom ?? '—' }}</td>
                                    <td class="text-center"><span class="badge-niveau">{{ $filiere->niveau }}</span></td>
                                    <td class="text-center">{{ $filiere->duree_annees }} an(s)</td>
                                    <td class="text-center">{{ $filiere->matieres->sum('credit') }}</td>
                                    <td class="text-center">
                                        <span
                                            class="badge-niveau">{{ $filiere->matieres_count }}</span>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="{{ route('filieres.show', $filiere) }}" class="btn-action btn-voir"
                                                title="Voir"><i class="bi bi-eye"></i></a>
                                            <a href="{{ route('filieres.edit', $filiere) }}" class="btn-action btn-edit"
                                                title="Modifier"><i class="bi bi-pencil"></i></a>
                                            <form action="{{ route('filieres.destroy', $filiere) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete" title="Supprimer"
                                                    onclick="return confirm('Supprimer cette filière ?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="pagination-wrapper">{{ $filieres->links() }}</div>
        @endif
    </div>
@endsection
