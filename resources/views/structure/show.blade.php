@extends('layouts.app')

@section('content')
<div class="container my-5">

  {{-- En-tête principale --}}
  <div class="bg-primary text-white p-4 rounded mb-4 shadow-sm">
    <h2 class="mb-0">
      <i class="fas fa-building"></i> {{ $structure->acronyme ?? 'Aucun acronyme' }}
    </h2>
    <small class="d-block">{{ $structure->nom_structure ?? 'Aucune dénomination' }}</small>
  </div>

  {{-- Bloc d'infos clés --}}
  <div class="row g-3 mb-4">
    <div class="col-md-3">
      <div class="p-3 rounded shadow-sm abf-box">
        <div class="abf-title">Catégorie juridique</div>
        <div class="abf-muted">{{ $structure->categorie_juridique ?? 'Aucune catégorie juridique' }}</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="p-3 rounded shadow-sm abf-box">
        <div class="abf-title">Profil cible</div>
        <div class="abf-muted">{{ $structure->profil_cible ?? 'Aucun profil cible' }}</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="p-3 rounded shadow-sm abf-box">
        <div class="abf-title">Zone d'intervention</div>
        <div><span class="badge bg-warning">{{ $structure->zone_intervention ?? 'Aucune zone d\'intervention' }}</span></div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="p-3 rounded shadow-sm abf-box">
        <div class="abf-title">Date de création</div>
        <div class="abf-muted">{{ $structure->date_creation ?? 'Aucune date de création' }}</div>
      </div>
    </div>
  </div>

  {{-- Coordonnées --}}
  <div class="card mb-4">
    <div class="card-header bg-primary text-white">📍 Coordonnées</div>
    <div class="card-body">
      <p><i class="fas fa-map-marker-alt"></i> {{ $structure->adresse ?? 'Adresse inconnue' }}, {{ $structure->region ?? 'Région non spécifiée' }}, {{ $structure->pays ?? 'Pays non précisé' }}</p>
      <p><i class="fas fa-phone"></i> {{ $structure->telephone ?? 'Aucun téléphone' }} | <i class="fas fa-envelope"></i> {{ $structure->email ?? 'Aucun email' }}</p>
      <p><i class="fas fa-globe"></i> {{ $structure->site_web ?? 'Aucun site web' }}</p>
    </div>
  </div>

  {{-- Objectifs, mission, vision --}}
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-header bg-primary text-white">🎯 Objectifs</div>
        <div class="card-body">{{ $structure->objectifs ?? 'Aucun objectif' }}</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-header bg-primary text-white">🧭 Mission</div>
        <div class="card-body">{{ $structure->mission ?? 'Aucune mission' }}</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-header bg-primary text-white">🌟 Vision</div>
        <div class="card-body">{{ $structure->vision ?? 'Aucune vision' }}</div>
      </div>
    </div>
  </div>

  {{-- Domaines d'intervention --}}
  <div class="card mb-4">
    <div class="card-header bg-primary text-dark">🌐 Domaines d'intervention</div>
    <div class="card-body">
      @forelse($structure->domaines_structure as $domaine)
        <span class="badge bg-warning text-dark m-1 px-3 py-2">{{ $domaine->nom_domaine }}</span>
      @empty
        <p class="text-muted">Aucun domaine d'intervention enregistré.</p>
      @endforelse
    </div>
  </div>

  {{-- Partenaires et Expériences --}}
  <div class="card mt-4">
    <div class="card-header bg-primary">
      <h4 class="card-title mb-0">
        <i class="fas fa-handshake text-warning me-2"></i> Partenaires
      </h4>
    </div>
    <div class="card-body">
      <p class="text-muted">{{ $structure->partenaires ?? 'Aucun partenaire renseigné' }}</p>
      <hr>
      <div class="mb-4">
        <h5><i class="fas fa-briefcase text-primary me-2"></i> Expérience en mobilisation de ressources</h5>
        <p class="text-muted">{{ $structure->exp_mobilisation_ressources ?? 'Aucune expérience renseignée' }}</p>
      </div>
      <div class="mb-4">
        <h5><i class="fas fa-briefcase text-primary me-2"></i> Expérience en mobilisation de soutien</h5>
        <p class="text-muted">{{ $structure->exp_mobilisation_soutien ?? 'Aucune expérience renseignée' }}</p>
      </div>
      <div>
        <h5><i class="fas fa-briefcase text-primary me-2"></i> Autres expériences</h5>
        <p class="text-muted">{{ $structure->autre_experiences ?? 'Aucune autre expérience' }}</p>
      </div>
    </div>
  </div>

  {{-- Projets --}}
  <div class="mb-4">
    <h4 class="mb-3">📁 Projets</h4>
    <div class="row">
      @forelse($structure->projets_structure as $projet)
        <div class="col-md-6 mb-3">
          <div class="card h-100 shadow-sm">
            <div class="card-header bg-primary text-dark">{{ $projet->type ?? 'Type non précisé' }}</div>
            <div class="card-body">
              <h6 class="card-subtitle mb-2 text-muted">{{ $projet->titre ?? 'Titre manquant' }}</h6>
              <p class="card-text">{{ $projet->description ?? 'Aucune description' }}</p>
            </div>
          </div>
        </div>
      @empty
        <p class="text-muted">Aucun projet enregistré.</p>
      @endforelse
    </div>
  </div>

  {{-- Boutons d'action --}}
  <div class="mt-4 d-flex justify-content-between">
    <a href="{{ route('structures.index') }}" class="btn btn-secondary">
      <i class="fas fa-arrow-left"></i> Retour
    </a>
    <a href="{{ route('structures.edit', $structure->id) }}" class="btn btn-warning">
      <i class="fas fa-edit"></i> Modifier
    </a>
  </div>

</div>
@endsection

@push('css')
<style>
  .abf-box {
    background-color: #f4f9f4;
    border-left: 5px solid #295EE9;
    transition: transform 0.2s ease, box-shadow 0.3s ease;
  }

  .abf-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 15px rgba(255, 85, 0, 0.2);
  }

  .abf-title {
    color: #295EE9;
    font-weight: 600;
  }

  .abf-muted {
    color: #555;
  }
</style>
@endpush
