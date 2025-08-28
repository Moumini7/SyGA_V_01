@extends('layouts.app')

@section('content')
<div class="container-fluid my-5">

  {{-- En-tête principale --}}
  <div class="bg-primary text-white p-4 rounded mb-4 shadow-sm">
    <h2 class="mb-0">
      <i class="fas fa-building"></i> {{ $structureFormee->structure->acronyme ?? 'Aucun acronyme' }}
    </h2>
    <small class="d-block">{{ $structureFormee->structure->nom_structure ?? 'Aucune dénomination' }}</small>
  </div>


    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Titre</div>
        <div class="card-body">
            <div><span class="badge bg-warning"> {{ $structureFormee->titre_projet ?? 'Non renseigné' }}</span></div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Descriptions</div>
        <div class="card-body">
           <strong> <p>{{ $structureFormee->description ?? 'Non renseignée' }}</p></strong>
        </div>
    </div>

    {{-- Informations sur l'accompagnement --}}
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="p-3 rounded shadow-sm abf-box">
        <div class="abf-title">Programme</div>
        <div class="abf-muted">{{ $structureFormee->programme }}</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="p-3 rounded shadow-sm abf-box">
        <div class="abf-title">Type d'accompagnement</div>
        <div class="abf-muted">{{ $structureFormee->type_formation }}</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="p-3 rounded shadow-sm abf-box">
        <div class="abf-title">Année</div>
        <div class="abf-muted">{{ $structureFormee->annee }}</div>
      </div>
    </div>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="p-3 rounded shadow-sm abf-box">
        <div class="abf-title">Date de demarrage</div>
        <div class="abf-muted">{{ $structureFormee->date_debut ?? 'N/A' }}</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="p-3 rounded shadow-sm abf-box">
        <div class="abf-title">Domaine du projet</div>
        <div class="abf-muted">{{ $structureFormee->domaine?->nom ?? 'Non précisé' }}</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="p-3 rounded shadow-sm abf-box">
        <div class="abf-title">Zone d'intervention</div>
        <div class="abf-muted">{{ $structureFormee->zone_intervention ?? 'Non précisée' }}</div>
      </div>
    </div>
  </div>

    <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="p-3 rounded shadow-sm abf-box">
        <div class="abf-title">Nombre de bénéficiaires</div>
        <div class="abf-muted">{{ $structureFormee->beneficiaires ?? 'N/A' }}</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="p-3 rounded shadow-sm abf-box">
        <div class="abf-title">Montant du projet</div>
        <div class="abf-muted">{{ number_format($structureFormee->montant_projet, 0, ',', ' ') ?? 'N/A' }} FCFA</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="p-3 rounded shadow-sm abf-box">
        <div class="abf-title">Apport local</div>
        <div class="abf-muted">{{ number_format($structureFormee->montant_mobilise, 0, ',', ' ') ?? 'N/A' }} FCFA</div>
      </div>
    </div>
  </div>

  {{-- Rapport PDF --}}

      <div class="card mb-4">
        <div class="card-header bg-primary text-white">Plan de mise en œuvre :</div>
        <div class="card-body">
            @if($structureFormee->rapport_pdf)
                <div class="mb-4">
                    <a href="{{ asset('storage/'.$structureFormee->rapport_pdf) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-file-pdf fa-2x text-danger me-2"></i> Voir le fichier PDF
                    </a>
                </p>
                </div>
            @else
                <span class="text-muted fst-italic">Aucun rapport PDF disponible</span>
            @endif
        </div>
    </div>


  {{-- Boutons d'action --}}
  <div class="mt-4 d-flex justify-content-between">
    <a href="{{ route('structures-formees.index') }}" class="btn btn-secondary">
      <i class="fas fa-arrow-left"></i> Retour
    </a>
    <a href="{{ route('structures-formees.edit', $structureFormee->id) }}" class="btn btn-warning">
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
