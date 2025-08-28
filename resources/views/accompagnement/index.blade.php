@extends('layouts.app')

@section('title', 'Enregistrer structure')

@section('content')

<div style="margin-borrom: 50px;"></div>
<div class="container-fluid mt-6 mb-6">

    {{-- Titre --}}
    <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">
                <i class="fas fa-folder-open text-primary me-2"></i> <strong>Liste de accompagnements </strong>
            </h1>
            <p class="text-muted mb-0">Veuillez remplir le formulaire ci-dessous pour enregistrer un accompagnement</p>
        </div>
        <a href="{{ route('accompagnements.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i> Enregistrer un accompagnement
        </a>
    </div>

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
    <div class="table-responsive mb-2">

            <table id="datatable" class="table table-bordered table-striped align-middle">>
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nom court</th>
                        <th>Nom complet</th>
                        <th>Description</th>
                        <th class="text-center" style="width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($accompagnements as $accompagnement)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $accompagnement->nom_court }}</td>
                            <td>{{ $accompagnement->nom }}</td>
                            <td>{{ Str::limit($accompagnement->description, 50) }}</td>
                            <td class="text-center">
                                <a href="{{ route('accompagnements.edit', $accompagnement->id) }}" class="btn btn-sm btn-primary" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('accompagnements.destroy', $accompagnement->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Aucun accompagnement trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

    </div>
</div>
@endsection

{{-- CSS DataTables --}}
@push('css')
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
    <!-- Extensions Buttons -->
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pdfmake@0.1.70/build/pdfmake.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pdfmake@0.1.70/build/vfs_fonts.js"></script>

    <script>
    $('#datatable').DataTable({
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
            processing:     "Traitement en cours...",
            search:         "Rechercher&nbsp;:",
            lengthMenu:     "Afficher _MENU_ éléments",
            info:           "Affichage de l'élément _START_ à _END_ sur _TOTAL_ éléments",
            infoEmpty:      "Affichage de l'élément 0 à 0 sur 0 élément",
            infoFiltered:   "(filtré de _MAX_ éléments au total)",
            infoPostFix:    "",
            loadingRecords: "Chargement en cours...",
            zeroRecords:    "Aucun élément correspondant trouvé",
            emptyTable:     "Aucune donnée disponible dans le tableau",
            paginate: {
                first:      "Premier",
                previous:   "Précédent",
                next:       "Suivant",
                last:       "Dernier"
            },
            aria: {
                sortAscending:  ": activer pour trier la colonne par ordre croissant",
                sortDescending: ": activer pour trier la colonne par ordre décroissant"
            },
            buttons: {
                copy: "Copier",
                excel: "Exporter Excel",
                csv: "Exporter CSV",
                pdf: "Exporter PDF",
                print: "Imprimer"
            }
        }
    });

    </script>
@endpush
