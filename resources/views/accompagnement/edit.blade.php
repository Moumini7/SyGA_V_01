@extends('layouts.app')

@section('title', 'Modifier Accompagnement')

@push('css')
<style>
    .form-control:focus {
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    {{-- Header --}}
    <div class="mb-4">
        <h1 class="fw-bold text-dark">
            <i class="fas fa-edit text-primary me-2"></i> Modifier l'accompagnement
        </h1>
        <p class="text-muted">Modifiez les informations ci-dessous pour mettre à jour cet accompagnement.</p>
    </div>

    {{-- Formulaire --}}
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <form action="{{ route('accompagnements.update', $accompagnement->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nom court --}}
            <div class="mb-4">
                <label for="nom_court" class="form-label fw-semibold">Nom court <span class="text-danger">*</span></label>
                <input type="text" name="nom_court" id="nom_court" class="form-control @error('nom_court') is-invalid @enderror"
                       value="{{ old('nom_court', $accompagnement->nom_court) }}" placeholder="Ex. : Accompagnement RH">
                @error('nom_court')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Nom complet --}}
            <div class="mb-4">
                <label for="nom" class="form-label fw-semibold">Nom complet <span class="text-danger">*</span></label>
                <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror"
                       value="{{ old('nom', $accompagnement->nom) }}" placeholder="Ex. : Accompagnement en gestion des ressources humaines">
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Description --}}
            <div class="mb-4">
                <label for="description" class="form-label fw-semibold">Description</label>
                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                          rows="4" placeholder="Détaillez l’objectif, les bénéficiaires, etc.">{{ old('description', $accompagnement->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Boutons --}}
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('accompagnements.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Retour
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
