@extends('layouts.app')

@section('title', 'Enregistrer structure')

@section('content')
<div style="margin-borrom: 50px;"></div>
<div class="container-fluid mt-6 mb-6">

    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">
                <i class="fas fa-building text-primary me-2"></i> <strong>Liste des structures accompagnées</strong>
            </h1>
            <p class="text-muted mb-0">Mettez à jour les informations de la structure accompagnées dans le cadre du programme MS/MRL.</p>
        </div>
        <a href="{{ route('structures-formees.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i> Ajouter une structure accompagnées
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
{{-- Tableau des structures --}}
<div class="card border-0 rounded-4 mb-4">
    <div class="card-body">

        <div class="table-responsive">
<table id="structuresTable" class="table table-hover table-bordered align-middle w-100">
    <thead class="table-light text-center align-middle">
        <tr>
            <th>Structure</th>
            <th>Programme</th>
            <th>Formation</th>
            <th>Année</th>
            <th>Zone</th>
            <th>Apport</th>
            <th>Plan</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($structuresFormees as $formee)
            <tr>
                {{-- Structure --}}
                <td>
                    <strong>{{ $formee->structure->acronyme ?? '—' }}</strong>
                    <div class="text-muted small fst-italic">
                        {{ $formee->structure->nom_structure ?? '' }}
                    </div>
                </td>

                {{-- Programme --}}
                <td>{{ $formee->programme }}</td>

                {{-- Type de formation --}}
                <td>
                    <span class="badge bg-warning text-dark">
                        {{ $formee->type_formation }}
                    </span>
                </td>

                {{-- Année --}}
                <td>
                    <span class="badge bg-primary border">
                        {{ $formee->annee }}
                    </span>
                </td>

              {{-- Zone d’intervention --}}
                <td>{{ $formee->zone_intervention ?? '—' }}</td>

                {{-- Montant mobilisé --}}
                <td>
                    @if ($formee->montant_mobilise)
                        {{ number_format($formee->montant_mobilise, 0, ',', ' ') }} FCFA
                    @else
                        —
                    @endif
                </td>

                {{-- Rapport PDF --}}
                <td class="text-center">
                    @if ($formee->rapport_pdf)
                        <a href="{{ asset('storage/' . $formee->rapport_pdf) }}" target="_blank" title="Télécharger le plan PDF">
                            <i class="fas fa-file-pdf text-danger fa-lg"></i>
                        </a>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>

                {{-- Actions --}}
                <td class="text-center">
                    <a href="{{ route('structures-formees.show', $formee->id) }}"
                        class="btn btn-sm btn-primary me-1" title="Voir les détails">
                            <i class="fas fa-eye"></i>
                    </a>

                    <a href="{{ route('structures-formees.edit', $formee->id) }}"
                       class="btn btn-sm btn-warning me-1" title="Modifier">
                        <i class="fas fa-edit"></i>
                    </a>

                     {{-- Ajout d’un suivi --}}
                    <a href="{{ route('suivis.create') }}?structure_formee_id={{ $formee->id }}"
                    class="btn btn-sm btn-success me-1" title="Ajouter un suivi de projet">
                        <i class="fas fa-clipboard-check"></i>
                    </a>

                    <form action="{{ route('structures-formees.destroy', $formee->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Supprimer cette formation ?')"
                                class="btn btn-sm btn-danger"
                                title="Supprimer">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

        </div>

    </div>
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
    $('#structuresTable').DataTable({
        dom: 'Blfrtip', // B = Buttons, f = search, r = processing, t = table, i = info, p = pagination
        lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Tous"]],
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
        // Beautify select box
    setTimeout(function () {
        $('.dataTables_length select').addClass('form-select form-select-sm');
    }, 0);

    </script>
@endpush
