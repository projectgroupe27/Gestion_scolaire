@extends('layouts.app')
@section('title', 'Départements')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush
@section('content')
<div class="page-wrapper">
    <div class="page-header">
        <div>
            <h1><i class="bi bi-diagram-3 me-2" style="color:#6366f1"></i>Départements</h1>
            <p>Gestion des départements</p>
        </div>
        <a href="{{ route('departements.create') }}" class="btn-submit ms-auto">
            <i class="bi bi-plus-lg"></i> Nouveau département
        </a>
    </div>
    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if($departements->isEmpty())
        <div class="empty-state">
            <i class="bi bi-diagram-3"></i>
            <p>Aucun département enregistré</p>
        </div>
    @else
    <div class="table-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Département</th>
                        <th>Responsable</th>
                        <th class="text-center">Filières</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($departements as $departement)
                    <tr>
                        <td><div class="student-name">{{ $departement->nom }}</div></td>
                        <td>{{ optional($departement->personnel)->nom ?? '—' }}</td>
                        <td class="text-center">
                            <span class="badge-niveau">{{ $departement->filieres_count }}</span>
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('departements.show', $departement) }}" class="btn-action btn-voir" title="Voir"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('departements.edit', $departement) }}" class="btn-action btn-edit" title="Modifier"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('departements.destroy', $departement) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Supprimer"
                                            onclick="return confirm('Supprimer ce département ?')">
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
    <div class="pagination-wrapper">{{ $departements->links() }}</div>
    @endif
</div>
@endsection