@extends('adminlte::page')

@section('title', 'Statistiques')
{{-- Entete Tableau de bord --}}
@section('content_header')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-dark m-0">
            <i class="bi bi-graph-up-arrow fs-2 text-primary"></i>
            <strong>Statistiques</strong>
        </h1>
    </div> 
@stop

{{-- Body --}}
@section('content')

<div class="container py-4">
    <div class="row g-3">

<!-- Statistiques générales -->
<div class="col-md-4">
    <a href="{{ route('stats.index') }}" class="text-decoration-none">
        <div class="card shadow-sm border-0 card-hover">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 text-primary rounded p-3 me-3">
                    <i class="bi bi-bar-chart-line fs-2"></i> <!-- Icône adaptée aux statistiques -->
                </div>
                <div>
                    <h5 class="mb-0 fw-bold">Statistiques générales</h5>
                    <small class="text-muted">Afficher mes statistiques</small>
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


