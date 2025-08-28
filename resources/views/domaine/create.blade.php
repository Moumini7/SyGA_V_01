@extends('layouts.app')

@section('title', 'Enregistrer structure')



@section('content')
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">
                <i class="fas fa-folder-open text-primary me-2"></i> <strong>Enregistrer un domaine</strong>
            </h1>
            <p class="text-muted mb-0">Documentez les domaines d'interventions des associations.</p>
        </div>
        <a href="{{ route('domaines.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour à la liste
        </a>
    </div>

<div class="container-fluid mt-5 pb-5">
    {{-- Début formulaire --}}

    <fieldset class="border p-3 rounded mb-5 shadow-sm font-poppins bg-white">
    

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: @json(session('success')),
                    showConfirmButton: false,
                    timer: 3000
                });
            });
        </script>
    @elseif (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: @json(session('error')),
                    showConfirmButton: true
                });
            });
        </script>
    @elseif ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur de validation',
                    html: `{!! implode('<br>', $errors->all()) !!}`,
                    showConfirmButton: true
                });
            });
        </script>
    @endif

        <form action="{{ route('domaines.store') }}" method="POST">
        @csrf

        

        {{-- Nom du domaine --}}
        <div class="mb-3">
            <label for="nom" class="form-label">Nom du domaine</label>
            <input 
                type="text" 
                name="nom" 
                id="nom" 
                class="form-control @error('nom') is-invalid @enderror" 
                value="{{ old('nom') }}" 
                required 
                maxlength="50"
            >
            @error('nom')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Description du domaine --}}
        <div class="mb-3">
            <label for="description" class="form-label">Description du domaine</label>
            <textarea 
                name="description" 
                id="description" 
                class="form-control @error('description') is-invalid @enderror" 
                rows="4" 
                placeholder="Décrire brièvement ce domaine d’intervention..."
            >{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    
    </form>
    {{-- Fin formulaire --}}
    </fieldset>

    {{-- Bouton retour --}}
</div>
@stop

@push('css')

@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endpush
