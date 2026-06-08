@extends('layouts.app')
@section('title', 'Entités')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush
@section('content')
<div class="page-wrapper">

    <div class="page-header">
        <div>
            <h1><i class="bi bi-building me-2" style="color:#6366f1"></i>Entités</h1>
            <p>Gestion des entités académiques</p>
        </div>
        <a href="{{ route('entites.create') }}" class="btn-submit ms-auto">
            <i class="bi bi-plus-lg"></i> Nouvelle entité
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif

    @if($entites->isEmpty())
        <div class="empty-state">
            <i class="bi bi-building"></i>
            <p>Aucune entité enregistrée</p>
            <small>Créez votre première entité académique</small>
        </div>
    @else
    <div class="table-card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Entité</th>
                        <th>Sigle</th>
                        <th>Code</th>
                        <th class="text-center">Filières</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($entites as $entite)
                    <tr>
                        <td>
                            <div class="student-name">{{ $entite->nom }}</div>
                            @if($entite->description)
                                <div class="student-matricule">{{ Str::limit($entite->description, 60) }}</div>
                            @endif
                        </td>
                        <td>
                            @if($entite->sigle)
                                <span class="badge-niveau">{{ $entite->sigle }}</span>
                            @else — @endif
                        </td>
                        <td>{{ $entite->code ?? '—' }}</td>
                        <td class="text-center">
                            <span class="badge-niveau">{{ $entite->filieres_count }}</span>
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('entites.show', $entite) }}" class="btn-action btn-voir" title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('entites.edit', $entite) }}" class="btn-action btn-edit" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('entites.destroy', $entite) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Supprimer"
                                            onclick="return confirm('Supprimer cette entité ?')">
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
    <div class="pagination-wrapper">{{ $entites->links() }}</div>
    @endif

</div>
@endsection