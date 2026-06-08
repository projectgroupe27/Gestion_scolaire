@extends('layouts.app')
@section('title', 'Saisie des notes — Choisir une filière')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
@endpush
@section('content')
<div class="page-wrapper">

    <div class="page-header">
        <a href="{{ route('notes.choisir-entite') }}" class="back-btn"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h1><i class="fa fa-pen me-2" style="color:#6366f1"></i>Saisie des notes</h1>
            <p>Étape 2 sur 3 — Choisir une filière · <span style="color:#818cf8">{{ $entite->sigle ?? $entite->nom }}</span></p>
        </div>
    </div>

    {{-- Fil d'Ariane --}}
    <div class="breadcrumb-steps">
        <a href="{{ route('notes.choisir-entite') }}" class="step done"><i class="bi bi-building"></i> {{ $entite->sigle ?? 'Entité' }}</a>
        <i class="bi bi-chevron-right step-sep"></i>
        <span class="step active"><i class="fa fa-book-open"></i> Filière</span>
        <i class="bi bi-chevron-right step-sep"></i>
        <span class="step"><i class="fa fa-book"></i> Matière</span>
        <i class="bi bi-chevron-right step-sep"></i>
        <span class="step"><i class="fa fa-pen"></i> Saisie</span>
    </div>

    @if($filieres->isEmpty())
        <div class="empty-state">
            <i class="fa fa-book-open"></i>
            <p>Aucune filière dans cette entité</p>
        </div>
    @else
    <div class="choice-grid">
        @foreach($filieres as $filiere)
        <a href="{{ route('notes.choisir-matiere', [$entite, $filiere]) }}" class="choice-card">
            <div class="choice-icon bg2"><i class="fa fa-book-open"></i></div>
            <div class="choice-info">
                <div class="choice-title">{{ $filiere->nom }}</div>
                <div class="choice-sub">
                    <span class="badge-niveau">{{ $filiere->niveau }}</span>
                    @if($filiere->departement) · {{ $filiere->departement->nom }} @endif
                </div>
                <div class="choice-count">
                    <i class="fa fa-book"></i> {{ $filiere->matieres_count }} matière(s)
                </div>
            </div>
            <i class="bi bi-chevron-right choice-arrow"></i>
        </a>
        @endforeach
    </div>
    @endif

</div>
@endsection