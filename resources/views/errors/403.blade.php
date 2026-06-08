@extends('layouts.app')

@section('title', 'Accès refusé')

@push('styles')
    <link href="{{ asset('assets/css/403.css')}}" rel="stylesheet">
@endpush
@section('content')
<div class="max-w-lg mx-auto text-center mt-20 container" >
    <div class="text-8xl mb-2 ">🔒</div>
    <h1 class="text-4xl font-bold text-red-600 mb-3">403</h1>
    <p class="text-xl text-gray-700 font-semibold mb-2">Accès refusé</p>
    <p class="text-gray-500 mb-8">
        {{ $message ?? 'Vous n\'avez pas les droits nécessaires pour accéder à cette page.' }}
    </p>
    <div class="flex justify-center gap-4">
        <a href="{{ url()->previous() }}"
           class="border border-gray-300 px-5 py-2 rounded hover:bg-gray-50">
            ← Retour
        </a>
    </div>
</div>
@endsection