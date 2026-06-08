@extends('layouts.app')

@section('title', 'Paramètres')

@push('styles')
    <link href="{{ asset('assets/css/notes.css') }}" rel="stylesheet">
    <style>
        .param-section {
            background: #1e293b;
            border: 1px solid rgba(99, 102, 241, 0.15);
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 24px;
        }

        .param-section-title {
            color: #e2e8f0;
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(99, 102, 241, 0.15);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .param-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .param-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .param-group label {
            color: #94a3b8;
            font-size: 0.85rem;
        }

        .param-group input,
        .param-group select,
        .param-group textarea {
            background: #0f172a;
            border: 1px solid rgba(99, 102, 241, 0.3);
            border-radius: 8px;
            color: #e2e8f0;
            padding: 10px 14px;
            font-size: 0.9rem;
            width: 100%;
        }

        .param-group input:focus,
        .param-group select:focus {
            outline: none;
            border-color: #6366f1;
        }

        .toggle-switch {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 8px;
        }

        .toggle-switch input[type="checkbox"] {
            width: 40px;
            height: 22px;
            cursor: pointer;
            accent-color: #6366f1;
        }

        .param-footer {
            display: flex;
            justify-content: flex-end;
            padding-top: 20px;
            margin-top: 20px;
            border-top: 1px solid rgba(99, 102, 241, 0.1);
        }
    </style>
@endpush

@section('content')
    <div class="page-wrapper">

        {{-- En-tête --}}
        <div class="page-header">
            <div>
                <h1><i class="fa fa-cog me-2" style="color:#6366f1"></i>Paramètres</h1>
                <p>Configuration générale de l'établissement</p>
            </div>
        </div>

        {{-- Alertes --}}
        @if (session('success'))
            <div class="alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
        @endif

        {{-- ══════════════════════════════════════════
             FORMULAIRE 1 — Relevé de notes
        ══════════════════════════════════════════ --}}
        <form action="{{ route('parametres.admin.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="section" value="releve">

            <div class="param-section">
                <div class="param-section-title">
                    <i class="bi bi-file-earmark-text" style="color:#6366f1"></i>
                    Relevé de notes
                </div>
                <div class="param-grid">
                    <div class="param-group">
                        <label>Nom court (filigrane)</label>
                        <input type="text" name="nom_court_etablissement"
                            value="{{ old('nom_court_etablissement', $general['nom_court_etablissement'] ?? '') }}"
                            placeholder="Ex: FAST-UAC">
                    </div>
                    <div class="param-group">
                        <label>Ville</label>
                        <input type="text" name="ville_etablissement"
                            value="{{ old('ville_etablissement', $general['ville_etablissement'] ?? '') }}"
                            placeholder="Ex: Abomey-Calavi">
                    </div>
                    <div class="param-group">
                        <label>Titre du signataire</label>
                        <input type="text" name="titre_signataire"
                            value="{{ old('titre_signataire', $general['titre_signataire'] ?? '') }}"
                            placeholder="Ex: Le Vice-Doyen,">
                    </div>
                    <div class="param-group">
                        <label>Nom du signataire</label>
                        <input type="text" name="signataire_releve"
                            value="{{ old('signataire_releve', $general['signataire_releve'] ?? '') }}"
                            placeholder="Ex: Professeur ...">
                    </div>
                    <div class="param-group">
                        <label>Sous-titre logo gauche</label>
                        <input type="text" name="sous_titre_gauche"
                            value="{{ old('sous_titre_gauche', $general['sous_titre_gauche'] ?? '') }}">
                    </div>
                    <div class="param-group">
                        <label>Sous-titre logo droit</label>
                        <input type="text" name="sous_titre_droit"
                            value="{{ old('sous_titre_droit', $general['sous_titre_droit'] ?? '') }}">
                    </div>
                    <div class="param-group">
                        <label>Logo gauche</label>
                        <input type="file" name="logo_gauche" accept="image/*">
                        @if (!empty($general['logo_gauche']))
                            <img src="{{ asset('storage/' . $general['logo_gauche']) }}"
                                style="width:50px;margin-top:6px">
                        @endif
                    </div>
                    <div class="param-group">
                        <label>Logo droit</label>
                        <input type="file" name="logo_droit" accept="image/*">
                        @if (!empty($general['logo_droit']))
                            <img src="{{ asset('storage/' . $general['logo_droit']) }}"
                                style="width:50px;margin-top:6px">
                        @endif
                    </div>
                </div>

                <div class="param-footer">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-floppy me-1"></i> Enregistrer le relevé
                    </button>
                </div>
            </div>
        </form>

        {{-- ══════════════════════════════════════════
             FORMULAIRE 2 — Paramètres académiques
        ══════════════════════════════════════════ --}}
        <form action="{{ route('parametres.admin.update') }}" method="POST">
            @csrf
            <input type="hidden" name="section" value="academique">

            <div class="param-section">
                <div class="param-section-title">
                    <i class="bi bi-mortarboard-fill" style="color:#6366f1"></i>
                    Paramètres académiques
                </div>
                <div class="param-grid">
                    <div class="param-group">
                        <label>Année académique en cours <span style="color:#f87171">*</span></label>
                        <input type="text" name="annee_academique"
                            value="{{ old('annee_academique', $academique['annee_academique'] ?? '') }}"
                            placeholder="Ex: 2025-2026" required>
                        @error('annee_academique')
                            <small style="color:#f87171">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="param-group">
                        <label>Session active</label>
                        <select name="session_active">
                            <option value="normale"
                                {{ ($academique['session_active'] ?? 'normale') === 'normale' ? 'selected' : '' }}>
                                Normale
                            </option>
                            <option value="rattrapage"
                                {{ ($academique['session_active'] ?? '') === 'rattrapage' ? 'selected' : '' }}>
                                Rattrapage
                            </option>
                        </select>
                    </div>
                </div>

                <div class="param-footer">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-floppy me-1"></i> Enregistrer les paramètres académiques
                    </button>
                </div>
            </div>
        </form>

        {{-- ══════════════════════════════════════════
             FORMULAIRE 3 — Paramètres contestation
        ══════════════════════════════════════════ --}}
        <form action="{{ route('parametres.admin.update') }}" method="POST">
            @csrf
            <input type="hidden" name="section" value="contestation">

            <div class="param-section">
                <div class="param-section-title">
                    <i class="bi bi-flag" style="color:#6366f1"></i>
                    Paramètres des contestations
                </div>
                <div class="param-grid">
                    <div class="param-group">
                        <label>Délai de contestation (jours) <span style="color:#f87171">*</span></label>
                        <input type="number" name="delai_contestation"
                            value="{{ old('delai_contestation', $contestation['delai_contestation'] ?? 7) }}"
                            min="1" max="30" required>
                        <small style="color:#475569">Nombre de jours après la saisie pendant lesquels l'étudiant
                            peut contester</small>
                    </div>
                    <div class="param-group">
                        <label>Autoriser les contestations</label>
                        <div class="toggle-switch">
                            <input type="checkbox" name="contestation_active"
                                {{ ($contestation['contestation_active'] ?? '1') === '1' ? 'checked' : '' }}>
                            <span style="color:#94a3b8;font-size:0.9rem">
                                Activer la possibilité de contester une note
                            </span>
                        </div>
                    </div>
                </div>

                <div class="param-footer">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-floppy me-1"></i> Enregistrer les contestations
                    </button>
                </div>
            </div>
        </form>

    </div>
@endsection