@extends('layouts.app')
@section('title', 'Saisie des notes — Choisir une entité')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css')}}" rel="stylesheet">
@endpush
@section('content')
<div class="page-wrapper">

    <div class="page-header">
        <a href="{{ route('notes.index')}}" class="back-btn"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h1><i class="fa fa-pen me-2" style="color:#6366f1"></i>Saisie des notes</h1>
            <p>Étape 1 sur 3 — Choisir une entité</p>
        </div>
    </div>

    {{-- Fil d'Ariane --}}
    <div class="breadcrumb-steps">
        <span class="step active"><i class="bi bi-building"></i> Entité</span>
        <i class="bi bi-chevron-right step-sep"></i>
        <span class="step"><i class="fa fa-book-open"></i> Filière</span>
        <i class="bi bi-chevron-right step-sep"></i>
        <span class="step"><i class="fa fa-book"></i> Matière</span>
        <i class="bi bi-chevron-right step-sep"></i>
        <span class="step"><i class="fa fa-pen"></i> Saisie</span>
    </div>

    @if($entites->isEmpty())
        <div class="empty-state">
            <i class="bi bi-building"></i>
            <p>Aucune entité disponible</p>
        </div>
    @else
    <div class="choice-grid">
        @foreach($entites as $entite)
        <a href="{{ route('notes.choisir-filiere', $entite) }}" class="choice-card">
            <div class="choice-icon bg1"><i class="bi bi-building"></i></div>
            <div class="choice-info">
                <div class="choice-title">{{ $entite->nom }}</div>
                @if($entite->sigle)
                    <div class="choice-sub">{{ $entite->sigle }}</div>
                @endif
                <div class="choice-count">
                    <i class="fa fa-book-open"></i> {{ $entite->filieres_count }} filière(s)
                </div>
            </div>
            <i class="bi bi-chevron-right choice-arrow"></i>
        </a>
        @endforeach
    </div>
    @endif

</div>
@endsection