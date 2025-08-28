@extends('layouts.app')

@section('title', 'Enregistrer structure')

@section('content')
<div class="container-fluid mt-5">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">
                <i class="fas fa-folder-open text-primary me-2"></i> <strong>Liste des domaines d'interventions</strong>
            </h1>
            <p class="text-muted mb-0">Documentez les domaines d'interventions des associations.</p>
        </div>
        <a href="{{ route('domaines.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i> Ajouter un domaine
        </a>
    </div>

    <fieldset class="border p-3 rounded mb-5 shadow-sm font-poppins">

    @if (session('success'))
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        Swal.fire({
                            icon: 'success',
                            title: 'Succès',
                            text: @json(session('success')),
                            showConfirmButton: true,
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

    {{-- Tableau des structures --}}
    <div class="table-responsive">
        <table id="structuresTable" class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nom de domaine</th>
                    <th>Descritions</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($domaines as $index => $domaine)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $domaine->nom }}</td>
                        <td>{{ $domaine->description }}</td>
@php
    $user = Auth::user();
@endphp

<td class="text-nowrap">
    {{-- Bouton "Afficher" visible pour tous --}}
    <a href="{{ route('domaines.show', $domaine->id) }}" class="btn btn-sm btn-primary" title="Afficher">
        <i class="fas fa-eye"></i>
    </a>

    {{-- Bouton "Modifier" visible pour Admin et Root --}}
    @if(in_array($user->profil, ['Admin', 'Root']))
        <a href="{{ route('domaines.edit', $domaine->id) }}" class="btn btn-sm btn-warning" title="Modifier">
            <i class="fas fa-edit"></i>
        </a>
    @endif

    {{-- Bouton "Supprimer" visible uniquement pour Root --}}
    @if($user->profil === 'Root')
        <form action="{{ route('domaines.destroy', $domaine->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce domaine ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                <i class="fas fa-trash-alt"></i>
            </button>
        </form>
    @endif
</td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

{{-- CSS DataTables --}}
@push('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
       <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">

    <style>
        .font-poppins {
            font-family: 'Poppins', sans-serif;
        }
    </style>
@endpush

{{-- JS SweetAlert + jQuery + Bootstrap + DataTables --}}
@push('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <!-- Extensions Buttons -->
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pdfmake@0.1.70/build/pdfmake.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pdfmake@0.1.70/build/vfs_fonts.js"></script>

    <script>
$('#structuresTable').DataTable({
    dom: 'Bfrtip', // B = Buttons, f = search, r = processing, t = table, i = info, p = pagination
    buttons: [
        {
            extend: 'copyHtml5',
            text: 'Copier',
            className: 'btn btn-secondary btn-sm'
        },
        {
            extend: 'excelHtml5',
            text: 'Excel',
            className: 'btn btn-secondary btn-sm'
        },
        {
            extend: 'csvHtml5',
            text: 'CSV',
            className: 'btn btn-secondary btn-sm'
        },
        {
            extend: 'pdfHtml5',
            text: 'PDF',
            className: 'btn btn-secondary btn-sm'
        },
        {
            extend: 'print',
            text: 'Imprimer',
            className: 'btn btn-secondary btn-sm'
        }
    ],
    language: {
        url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json"
    }
});

    </script>
@endpush
