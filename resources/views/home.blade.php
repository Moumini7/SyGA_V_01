@extends('adminlte::page')

@section('title', 'Tableau de bord')
{{-- Entete Tableau de bord --}}
@section('content_header')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-dark m-0">
            <i class="bi bi-house-fill text-primary"></i>
            <strong>Tableau de bord</strong>
        </h1>
    </div>
    <div class="alert alert-primary shadow-sm mb-4">
        👋 Bonjour {{ Auth::user()->name }}, bienvenue sur SyGA. Voici un aperçu rapide des données clés et accès rapides.
    </div>  
@stop

{{-- Body --}}
@section('content')


<div class="container py-4">
    <div class="row g-3">

        <!-- Structure enregistrer -->
        <div class="col-md-3">
            <div class="card shadow-sm stat-card text-center">
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div class="me-3 text-primary fs-1">
                        <i class="fas fa-briefcase text-primary me-3"></i>
                    </div>
                    <div>
                        <div class="h3 fw-bold text-dark mb-0">{{ str_pad($nombreStructures, 4, '0', STR_PAD_LEFT) }}</div>
                        <small class="text-muted">Structures enregistrées</small>
                    </div>
                </div>
            </div>
        </div>

       
        <!-- Structure accompagnées -->
        <div class="col-md-3">
            <div class="card shadow-sm stat-card text-center">
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div class="me-3 text-danger fs-1">
                        <i class="fas fa-handshake text-primary me-3"></i>
                    </div>
                    <div>
                        <div class="h3 fw-bold text-dark mb-0">{{str_pad($nombreStructuresAccompagnees, 3, '0', STR_PAD_LEFT)}}</div>
                        <small class="text-muted">Structures accompagnées</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Suivis effectués -->
        <div class="col-md-3">
            <div class="card shadow-sm stat-card text-center">
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div class="me-3 text-warning fs-1">
                        <i class="fas fa-clipboard-list text-primary me-3"></i>
                    </div>
                    <div>
                        <div class="h3 fw-bold text-dark mb-0">{{str_pad($nombreStructures, 3, '0', STR_PAD_LEFT)}}</div>
                        <small class="text-muted">Suivis réalisés</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- programmes en cours -->
        <div class="col-md-3">
            <div class="card shadow-sm stat-card text-center">
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div class="me-3 text-info fs-1">
                        <i class="fas fa-project-diagram text-primary me-3"></i>
                    </div>
                    <div>
                        <div class="h3 fw-bold text-dark mb-0">{{str_pad($nombreProgrammes, 3, '0', STR_PAD_LEFT)}}</div>
                        <small class="text-muted">Programmes</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Accompagnements en cours -->
        <div class="col-md-3">
            <div class="card shadow-sm stat-card text-center">
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div class="me-3 text-primary fs-1">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div>
                        <div class="h3 fw-bold text-dark mb-0">{{str_pad($nombreAccompagnements, 2, '0', STR_PAD_LEFT)}}</div>
                        <small class="text-muted">Type d'accompagnements</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Utilisateurs -->
        <div class="col-md-3">
            <div class="card shadow-sm stat-card text-center">
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div class="me-3 text-primary fs-1">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div>
                        <div class="h3 fw-bold text-dark mb-0">{{str_pad($nombreStructures, 2, '0', STR_PAD_LEFT)}}</div>
                        <small class="text-muted">Utilisateurs</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Domaines d'intervention -->
        <div class="col-md-3">
            <div class="card shadow-sm stat-card text-center">
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div class="me-3 text-primary fs-1">
                        <i class="fas fa-stream"></i>
                    </div>
                    <div>
                        <div class="h3 fw-bold text-dark mb-0">{{str_pad($totalDomaines, 3, '0', STR_PAD_LEFT)}}</div>
                        <small class="text-muted">Domaines d'intervention</small>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="container py-4">
    <div class="row g-3">

        <!-- Créer une structure -->
        <div class="col-md-4">
            <a href="{{ route('structures.create') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-success bg-opacity-25 text-success rounded p-3 me-3">
                            <i class="bi bi-building-add fs-2"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Nouvelle structure</h5>
                            <small class="text-muted">Ajouter une organisation</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

            <!-- Liste des structures -->
        <div class="col-md-4">
            <a href="{{ route('structures.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-success bg-opacity-25 text-success rounded p-3 me-3">
                            <i class="bi bi-buildings fs-2"></i> {{-- Icône ajustée pour représenter un ensemble de structures --}}
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Structures enregistrées</h5>
                            <small class="text-muted">Voir toutes les organisations</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Ajouter une structure accompagnée -->
        <div class="col-md-4">
            <a href="{{ route('structures-formees.create') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-primary bg-opacity-25 text-primary rounded p-3 me-3">
                            <i class="bi bi-person-check fs-2"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Nouvel accompagnement</h5>
                            <small class="text-muted">Ajouter une structure accompagnée</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Liste des structures accompagnées -->
        <div class="col-md-4">
            <a href="{{ route('structures-formees.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-primary bg-opacity-25 text-primary rounded p-3 me-3">
                            <i class="bi bi-people fs-2"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Structures accompagnées</h5>
                            <small class="text-muted">Voir les accompagnements réalisés</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Ajouter un suivi -->
        <div class="col-md-4">
            <a href="{{ route('suivis.create') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-warning bg-opacity-25 text-warning rounded p-3 me-3">
                            <i class="bi bi-journal-plus fs-2"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Nouveau suivi</h5>
                            <small class="text-muted">Documenter une action terrain</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Liste des suivis -->
        <div class="col-md-4">
            <a href="{{ route('suivis.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-warning bg-opacity-25 text-warning rounded p-3 me-3">
                            <i class="bi bi-journal-text fs-2"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Historique des suivis</h5>
                            <small class="text-muted">Voir tous les suivis enregistrés</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Statistiques -->
        <div class="col-md-4">
            <a href="{{ route('statistiques') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-info bg-opacity-25 text-info rounded p-3 me-3">
                            <i class="bi bi-graph-up-arrow fs-2"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Statistiques</h5>
                            <small class="text-muted">Vue synthétique des données</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Paramètres -->
        <div class="col-md-4">
            <a href="{{ route('parametres') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 card-hover">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-dark bg-opacity-25 text-dark rounded p-3 me-3">
                            <i class="bi bi-gear fs-2"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Paramètres</h5>
                            <small class="text-muted">Configurer la plateforme</small>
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


