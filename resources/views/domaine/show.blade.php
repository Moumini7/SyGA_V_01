@extends('layouts.app')

@section('content')
<div class="container mt-4">
 
    <div class="bg-primary text-white p-4 rounded mb-4 shadow-sm" style="font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;">
        <h2 class="mb-0">
            <i class="fas fa-folder"></i> Détail du domaine d’intervention
        </h2>
        <small class="d-block"></small>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary  text-white">Nom</div>
        <div class="card-body">
        <p><i class="fas fa-signature"></i> {{ $domaine->nom }}
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary  text-white">Description</div>
        <div class="card-body">
        <p><i class="fas fa-id-badge"></i> {{ $domaine->description ?? 'Aucune description fournie.' }}
        </div>
    </div>
    
    <div class="mt-3">
        <a href="{{ route('domaines.index') }}" class="btn btn-secondary">Retour à la liste</a>
        <a href="{{ route('domaines.edit', $domaine->id) }}" class="btn btn-primary ms-2">Modifier</a>
    </div>
</div>
@endsection
