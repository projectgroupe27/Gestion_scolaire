{{-- report.blade.php --}}
@extends('layouts.public')
@section('title', 'Signaler un problème')

@section('content')

<h1><i class="bi bi-exclamation-triangle-fill me-2" style="color: #F59E0B;"></i>Signaler un problème</h1>
<hr class="public-divider">
<p>Décrivez le problème rencontré, nous vous répondrons dans les plus brefs délais.</p>

@if(session('success'))
    <div class="public-alert mb-4" style="border-color: rgba(16,185,129,0.4); color: #6EE7B7;">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
@endif

<div class="public-card mt-2">
    <form action="{{ route('report.send') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Votre nom</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   placeholder="Jean Dupont" value="{{ old('name') }}">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Votre email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   placeholder="exemple@email.com" value="{{ old('email') }}">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Type de problème</label>
            <select name="type" class="form-select @error('type') is-invalid @enderror">
                <option value="">-- Choisir --</option>
                <option value="bug">Bug technique</option>
                <option value="inscription">Problème d'inscription</option>
                <option value="note">Problème de note</option>
                <option value="compte">Problème de compte</option>
                <option value="autre">Autre</option>
            </select>
            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Description</label>
            <textarea name="message" rows="5"
                      class="form-control @error('message') is-invalid @enderror"
                      placeholder="Décrivez le problème en détail...">{{ old('message') }}</textarea>
            @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn w-100 fw-bold text-white"
                style="background-color: #1E3A5F; border-radius: 7px; padding: 10px;">
            <i class="bi bi-send-fill me-2"></i>Envoyer le signalement
        </button>
    </form>
</div>

@endsection