@extends('adminlte::page')

@section('title', 'Parametres')
{{-- Entete Tableau de bord --}}
@section('content_header')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-dark m-0">
            <i class="bi bi-gear fs-2"></i>
            <strong>Parametres</strong>
        </h1>
    </div> 
@stop

{{-- Body --}}
@section('content')

<div class="container py-4">
    <div class="row g-3">

        <!-- Accompagnements -->
        <div class="col-md-4">
            <a href="{{ route('accompagnements.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-info bg-opacity-25 text-info rounded p-3 me-3">
                           <i class="bi bi-people fs-2 text-info"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Liste Accompagnements</h5>
                            <small class="text-muted">Suivre les accompagnements réalisés</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

         <!-- Accompagnements -->
        <div class="col-md-4">
            <a href="{{ route('accompagnements.create') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-info bg-opacity-25 text-info rounded p-3 me-3">
                           <i class="bi bi-people fs-2 text-info"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Ajouter Accompagnements</h5>
                            <small class="text-muted">Suivre les accompagnements réalisés</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

<div class="container py-4">
    <div class="row g-3">

        <!-- Liste des Programmes -->
        <div class="col-md-4">
            <a href="{{ route('programmes.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-success bg-opacity-25 text-success rounded p-3 me-3">
                            <i class="bi bi-kanban fs-2"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Programmes</h5>
                            <small class="text-muted">Lister et gérer les programmes en cours</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Ajouter un programme -->
        <div class="col-md-4">
            <a href="{{ route('programmes.create') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-success bg-opacity-25 text-success rounded p-3 me-3">
                            <i class="bi bi-plus-square fs-2"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Ajouter un programme</h5>
                            <small class="text-muted">Créer un nouveau programme</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

<div class="container py-4">
    <div class="row g-3">
        <!-- Liste des Domaines -->
        <div class="col-md-4">
            <a href="{{ route('domaines.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-secondary bg-opacity-25 text-secondary rounded p-3 me-3">
                            <i class="bi bi-ui-checks fs-2"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Liste des Domaines</h5>
                            <small class="text-muted">Axes stratégiques d'intervention</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Ajouter un Domaine -->
        <div class="col-md-4">
            <a href="{{ route('domaines.create') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-secondary bg-opacity-25 text-secondary rounded p-3 me-3">
                            <i class="bi bi-folder-plus fs-2"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Ajouter un Domaine</h5>
                            <small class="text-muted">Déclarer un nouvel axe stratégique</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row g-3">

     <!-- Carte : Utilisateurs -->
        <div class="col-md-4">
            <a href="{{ route('users.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 text-warning rounded p-3 me-3">
                            <i class="bi bi-people-fill fs-2"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Utilisateurs</h5>
                            <small class="text-muted">Voir, ajouter et gérer les utilisateurs</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Mon profil -->
        <div class="col-md-4">
            <a href="{{ route('profil.edit') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 text-primary rounded p-3 me-3">
                            <i class="bi bi-person-circle fs-2"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Mon profil</h5>
                            <small class="text-muted">Modifier mes informations personnelles</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

@endsection


@push('css')
<!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .card-custom {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        transition: 0.3s ease-in-out;
        }

        .card-custom:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .card-hover:hover {
        box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
        transform: translateY(5px);
        transition: 0.3s ease-in-out;
    }


        .card-footer {
        border-top: none;
        font-size: 0.875rem;
        color: #fff;
        font-weight: 500;
        }

        .icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        }
    </style>

    <style>
    .stat-card {
        background-color: #ffffff;
        border: none;
        border-radius: 12px;
        transition: 0.3s ease-in-out;
        background-image: url('/images/card-bg-light.png'); /* facultatif pour motif en fond */
        background-repeat: no-repeat;
        background-position: top left;
        background-size: contain;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    </style>
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush


