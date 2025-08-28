@extends('layouts.app')

@section('title', 'Nouveau Programme')

@push('css')
<style>
    .card-hover:hover {
        box-shadow: 0 0 20px rgba(0,0,0,0.08);
        transform: translateY(-3px);
        transition: 0.3s ease-in-out;
    }
    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        border-color: #0d6efd;
    }
    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #343a40;
        border-bottom: 1px solid #dee2e6;
        padding-bottom: 8px;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">
                <i class="fas fa-building text-primary me-2"></i> <strong>Enregistrer un programme</strong>
            </h1>
            <p class="text-muted mb-0">Documenter les informations d'un programme</p>
        </div>
        <a href="{{ route('programmes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour à la liste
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
    <form method="POST" action="{{ route('programmes.store') }}" class="card border-0 shadow-sm rounded-4 card-hover p-4">
        @csrf

        {{-- Bloc : Informations Programme --}}
        <div class="section-title">Informations sur le programme</div>

        <div class="row g-4">
            <div class="col-md-12">
                <label for="nom_court" class="form-label fw-semibold">Nom court <span class="text-danger">*</span></label>
                <input type="text" name="nom_court" id="nom_court" class="form-control @error('nom_court') is-invalid @enderror"
                       value="{{ old('nom_court') }}" placeholder="Ex : CTGA" required>
                @error('nom_court')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label for="nom" class="form-label fw-semibold">Nom complet <span class="text-danger">*</span></label>
                <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror"
                       value="{{ old('nom') }}" placeholder="Ex : Change the Game Academy" required>
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label fw-semibold">Description</label>
                <textarea name="description" id="description" rows="4"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Décrivez le programme, ses objectifs, son public cible...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Bouton de validation --}}
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('programmes.index') }}" class="btn btn-warning">
                    <i class="fas fa-arrow-left me-1"></i> Retour
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Enregistrer
                </button>
            </div>
    </form>
</div>
@endsection
@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endpush