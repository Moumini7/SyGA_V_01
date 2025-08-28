@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">
                <i class="fas fa-building text-primary me-2"></i> <strong>Nouvelle structure accompagnée</strong>
            </h1>
            <p class="text-muted mb-0">Veuillez remplir le formulaire ci-dessous pour enregistrer une structure accompagnée</p>
        </div>
        <a href="{{ route('structures-formees.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour à la liste
        </a>
    </div>

    {{-- Formulaire --}}
    <div class="card border-0 rounded-4">
        <div class="card-body">
            <form method="POST" action="{{ route('structures-formees.store') }}" enctype="multipart/form-data">
                @csrf

                @include('components.forms.structures.form', ['formMode' => 'create'])

            </form>
        </div>
    </div>
</div>
@endsection
