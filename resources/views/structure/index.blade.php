@extends('layouts.app')

@section('title', 'Enregistrer structure')

@section('content')
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">
                <i class="fas fa-folder-open text-primary me-2"></i> <strong>Liste des structures</strong>
            </h1>
            <p class="text-muted mb-0">Documentez les structures enregistrer.</p>
        </div>
        <a href="{{ route('domaines.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i> Ajouter un domaine
        </a>
    </div>

<div style="margin-borrom: 50px;"></div>
<div class="container-fluid mt-6 mb-6">

    <fieldset class="border p-3 rounded mb-5 shadow-sm font-poppins bg-white">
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
        <table id="structuresTable" class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Acronyme</th>
                    <th>Date de création</th>
                    <th>Pays</th>
                    <th>Catégorie juridique</th>
                    <th>Contact</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($structures as $index => $structure)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <span data-bs-toggle="tooltip" title="{{ $structure->nom_structure }}">
                                {{ $structure->acronyme }}
                            </span>
                        </td>
                        <td>
                            {{ $structure->date_creation ? \Carbon\Carbon::parse($structure->date_creation)->format('d/m/Y') : 'N/A' }}
                        </td>
                        <td>{{ $structure->pays }}</td>
                        <td>{{ $structure->categorie_juridique }}</td>
                        <td>{{ $structure->telephone }}</td>
                        @php
                            $user = Auth::user();
                        @endphp

                        <td class="text-nowrap">
                            {{-- Afficher pour tous les profils --}}
                            <a href="{{ route('structures.show', $structure->id) }}" class="btn btn-sm btn-primary" title="Afficher">
                                <i class="fas fa-eye"></i>
                            </a>

                            {{-- Afficher pour Admin et Root --}}
                            @if(in_array($user->profil, ['Admin', 'Root']))
                                <a href="{{ route('structures.edit', $structure->id) }}" class="btn btn-sm btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                            @endif

                            {{-- Afficher seulement pour Root --}}
                            @if($user->profil === 'Root')
                                <form action="{{ route('structures.destroy', $structure->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette structure ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>

                                @if ($structure->recepisse)
                                    <a href="{{ asset('storage/' . $structure->recepisse) }}" class="btn btn-sm btn-info" target="_blank" title="Voir le récépissé">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                @endif
                            @endif   
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    </fieldset>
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
    $('#structuresTable').DataTable({
        dom: 'Bfrtip', // B = Buttons, f = search, r = processing, t = table, i = info, p = pagination
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Tous"]],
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
