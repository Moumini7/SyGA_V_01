@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <fieldset class="border p-3 rounded mb-5 shadow-sm font-poppins">
        <legend class="w-auto px-2">Enregistrement</legend>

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
    <form action="{{ route('domaines.update', $domaine->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Nom du domaine --}}
        <div class="mb-3">
            <label for="nom" class="form-label">Nom du domaine</label>
            <input 
                type="text" 
                name="nom" 
                id="nom" 
                class="form-control @error('nom') is-invalid @enderror" 
                value="{{ old('nom', $domaine->nom) }}" 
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
            >{{ old('description', $domaine->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('domaines.index') }}" class="btn btn-secondary ms-2">Annuler</a>
    </form>
    </fieldset>
</div>
@endsection

@section('scripts')
    {{-- SweetAlert CDN (ou depuis un fichier local si tu préfères) --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@endsection
