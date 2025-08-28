@extends('layouts.app')

@section('title', 'Nouvel Accompagnement')

@push('css')
<style>
    .form-control:focus {
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-5">
    {{-- Header --}}

    <div class="mb-4 mt-5">
        <h2 class="fw-bold text-success-emphasis">
             <i class="fas fa-layer-group text-primary me-2"></i> </i><strong> Ajouter un nouvel accompagnement </strong> 
        </h2>
        <p class="text-muted">Remplissez les informations ci-dessous pour créer un accompagnement..</p>
            <a href="{{ route('accompagnements.create') }}" class="btn btn-primary fw-bold">
        <i class="fas fa-save me-1"></i></i> Enregistrer un accompagnement
    </a>
    </div>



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
    {{-- Formulaire --}}
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <form action="{{ route('accompagnements.store') }}" method="POST">
            @csrf

            {{-- Nom court --}}
            <div class="mb-4">
                <label for="nom_court" class="form-label fw-semibold">Nom court <span class="text-danger">*</span></label>
                <input type="text" name="nom_court" id="nom_court" class="form-control @error('nom_court') is-invalid @enderror"
                       value="{{ old('nom_court') }}" placeholder="Ex. : Accompagnement RH">
                @error('nom_court')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Nom complet --}}
            <div class="mb-4">
                <label for="nom" class="form-label fw-semibold">Nom complet <span class="text-danger">*</span></label>
                <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror"
                       value="{{ old('nom') }}" placeholder="Ex. : Accompagnement en gestion des ressources humaines">
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Description --}}
            <div class="mb-4">
                <label for="description" class="form-label fw-semibold">Description</label>
                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                          rows="4" placeholder="Détaillez l’objectif, les bénéficiaires, etc.">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Boutons --}}
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('accompagnements.index') }}" class="btn btn-warning">
                    <i class="fas fa-arrow-left me-1"></i> Retour
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endpush
