@extends('layouts.app')
@section('title', 'Modifier note')
@push('styles')
    <link href="{{ asset('assets/css/inscription.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/notes.css') }}" rel="stylesheet">
@endpush
@section('content')
<div class="page-wrapper">

    <div class="page-header">
        <a href="{{ route('notes.show', $note) }}" class="back-btn"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h1><i class="fa fa-pen me-2" style="color:#6366f1"></i>Modifier la note</h1>
            <p>{{ $note->matiere?->nom }} — {{ $note->etudiant?->prenom }} {{ $note->etudiant?->nom }}</p>
        </div>
    </div>

    @if($errors->any())
        <div class="alert-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="form-card" style="max-width:500px">
        <form action="{{ route('notes.update', $note) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-section">
                <div class="section-title"><i class="fa fa-pen"></i> Modifier la note</div>

                {{-- Infos contexte (lecture seule) --}}
                <div style="background:rgba(99,102,241,0.06);border-radius:10px;padding:14px 16px;margin-bottom:20px;font-size:0.85rem">
                    <div style="color:#94a3b8;margin-bottom:4px">Étudiant</div>
                    <div style="color:#e2e8f0;font-weight:600">{{ $note->etudiant?->prenom }} {{ $note->etudiant?->nom }}</div>
                    <div style="color:#94a3b8;margin-top:8px;margin-bottom:4px">Matière</div>
                    <div style="color:#e2e8f0;font-weight:600">{{ $note->matiere?->nom }}</div>
                    <div style="display:flex;gap:16px;margin-top:8px">
                        <div>
                            <span style="color:#94a3b8">Session : </span>
                            <span class="badge-niveau">{{ ucfirst($note->session) }}</span>
                        </div>
                        <div>
                            <span style="color:#94a3b8">Année : </span>
                            <span style="color:#e2e8f0">{{ $note->annee_academique }}</span>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="note">Nouvelle note <span class="required">*</span>
                        <small style="color:#475569;font-weight:400">(entre 0 et 20)</small>
                    </label>
                    <input type="number" name="note" id="note"
                           class="note-input @error('note') is-invalid @enderror"
                           style="width:100%;font-size:1.2rem;padding:12px 16px"
                           value="{{ old('note', $note?->note) }}"
                           min="0" max="20" step="0.25"
                           placeholder="—">
                    @error('note')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                {{-- Aperçu appréciation en temps réel --}}
                <div id="appreciationPreview" style="margin-top:12px;padding:10px 14px;border-radius:8px;
                     background:rgba(99,102,241,0.08);font-size:0.85rem;color:#94a3b8;display:none">
                    <i class="bi bi-info-circle me-1"></i>
                    Appréciation : <span id="appreciationText" style="color:#e2e8f0;font-weight:600"></span>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('notes.show', $note) }}" class="btn-cancel">
                    <i class="bi bi-x-lg"></i> Annuler
                </a>
                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-lg"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
// Aperçu de l'appréciation en temps réel
const noteInput   = document.getElementById('note');
const preview     = document.getElementById('appreciationPreview');
const appText     = document.getElementById('appreciationText');

function getAppreciation(note) {
    if (isNaN(note)) return '';
    if (note >= 18) return 'Excellent';
    if (note >= 16) return 'Très Bien';
    if (note >= 14) return 'Bien';
    if (note >= 12) return 'Assez Bien';
    if (note >= 10) return 'Passable';
    if (note >= 8)  return 'Insuffisant';
    return 'Très Insuffisant';
}

noteInput?.addEventListener('input', function () {
    const val = parseFloat(this.value);
    if (!isNaN(val) && val >= 0 && val <= 20) {
        appText.textContent = getAppreciation(val);
        preview.style.display = 'block';
        this.style.color        = val >= 10 ? '#34d399' : '#f87171';
        this.style.borderColor  = val >= 10 ? 'rgba(16,185,129,0.4)' : 'rgba(239,68,68,0.4)';
    } else {
        preview.style.display = 'none';
        this.style.color       = '';
        this.style.borderColor = '';
    }
});

// Déclencher au chargement si valeur déjà présente
if (noteInput?.value) noteInput.dispatchEvent(new Event('input'));
</script>
@endpush