@extends('layouts.app')

@section('content')
<div class="containerfluid py-4">

        {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">
                <i class="fas fa-clipboard-check text-primary me-2"></i> <strong>Enregistrer un utilisateur</strong>
            </h1>
            <p class="text-muted mb-0"></p> Créer un compte pour un nouvel utilisateur
        </div>
     <a href="{{ route('users.index') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Retour à la liste des utilisateurs
    </a>
    </div>

    <fieldset class="border p-3 rounded mb-5 shadow-sm font-poppins bg-white">

    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        @include('users.form')
        
        <div class="text-end mt-3">
            <button type="submit" class="btn btn-primary fw-bold">
                <i class="fas fa-save me-2"></i> Enregistrer
            </button>
        </div>
    </form>
    </fieldset>
</div>
@endsection
