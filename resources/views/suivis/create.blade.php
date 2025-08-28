@extends('layouts.app')

@section('title', 'Nouveau Suivi de Projet')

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
<div class="container-fluid py-5">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">
                <i class="fas fa-clipboard-check text-primary me-2"></i> <strong>Suivi de Projet Terrain</strong>
            </h1>
            <p class="text-muted mb-0">Documentez les résultats, les actions et les recommandations du terrain de façon stratégique.</p>
        </div>
        <a href="{{ route('suivis.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour aux suivis
        </a>
    </div>

    {{-- Formulaire --}}
    <form method="POST" action="{{ route('suivis.store') }}" class="card border-0 shadow-sm rounded-4 card-hover p-4">
        @csrf

        {{-- Bloc 1 : Informations générales --}}
        <div class="section-title">Informations générales</div>
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Date du suivi <span class="text-danger">*</span></label>
                <input type="date" name="date_suivi" class="form-control" required value="{{ old('date_suivi') }}">
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Projet accompagné <span class="text-danger">*</span></label>
                <select name="structure_formee_id" class="form-control" required>
                    <option value="">Sélectionner un projet</option>
                    @foreach ($structuresFormees as $formee)
                        <option value="{{ $formee->id }}"
                            {{ old('structure_formee_id', request('structure_formee_id')) == $formee->id ? 'selected' : '' }}>
                            {{ $formee->structure->acronyme ?? 'Projet' }} — {{ $formee->titre_projet ?? 'Sans titre' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Bloc 2 : Actions et résultats --}}
        <div class="section-title">Suivi de terrain</div>
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Actions réalisées <span class="text-danger">*</span></label>
                <textarea name="action_realisee" class="form-control" rows="4" required>{{ old('action_realisee') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Résultats observés <span class="text-danger">*</span></label>
                <textarea name="resultat_suivi" class="form-control" rows="4" required>{{ old('resultat_suivi') }}</textarea>
            </div>
        </div>

        {{-- Bloc 3 : Analyse & recommandations --}}
        <div class="section-title">Analyse & Recommandations</div>
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Difficultés rencontrées</label>
                <textarea name="difficulte_rencontree" class="form-control" rows="3">{{ old('difficulte_rencontree') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Solutions proposées</label>
                <textarea name="solution_proposee" class="form-control" rows="3">{{ old('solution_proposee') }}</textarea>
            </div>
        </div>

        {{-- Bloc 4 : Retours & suggestions --}}
        <div class="section-title">Retours des acteurs</div>
        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Suggestions des bénéficiaires</label>
                <textarea name="suggestion_proposee" class="form-control" rows="3">{{ old('suggestion_proposee') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Recommandations du suiveur</label>
                <textarea name="suggestion_suiveur" class="form-control" rows="3">{{ old('suggestion_suiveur') }}</textarea>
            </div>
        </div>

        {{-- Bouton final --}}
        <div class="d-flex justify-content-end mt-5">
            <button type="submit" class="btn btn-primary px-4 shadow">
                <i class="fas fa-save me-2"></i> Enregistrer le suivi
            </button>
        </div>
    </form>
</div>
@endsection
