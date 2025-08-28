@extends('layouts.app')

@section('title', 'Gestion des histoires')

@section('content')
<div style="margin-top:50px;"></div>

<div class="container mt-4">
    <h3 class="mb-4">📚 Histoires à succès</h3>

<div class="mb-3 d-flex justify-content-end">
    <a href="{{ route('histoires.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Ajouter une nouvelle histoire
    </a>
</div>

    <table id="structuresTable" class="table table-bordered table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($histoires as $histoire)
                <tr>
                    <td>{{ $histoire->titre }}</td>
                    <td>{{ $histoire->auteur }}</td>
                    <td>
                        @if($histoire->statut === 'publie')
                            <span class="badge bg-success">Publié</span>
                        @else
                            <span class="badge bg-warning">En attente</span>
                        @endif
                    </td>
                    <td>
                        @if($histoire->statut === 'en_attente')
                            <form action="{{ route('histoires.approuver', $histoire->id) }}" method="POST" style="display: inline;">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success">✅ Approuver</button>
                            </form>
                        @else
                            <em>—</em>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div>{{ $histoires->links() }}</div>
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
