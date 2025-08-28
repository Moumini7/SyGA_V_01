@extends('layouts.app')

@section('title', 'Enregistrer structure')

@section('content')
<div class="container mt-5">
    <div class="bg-primary text-white p-4 rounded mb-4 shadow-sm font-poppins">
        <h2 class="mb-0">
            <i class="fas fa-building"></i> Liste des structures
        </h2>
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
    <div class="table-responsive">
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
                        <td class="text-nowrap">
                            <a href="{{ route('structures.show', $structure->id) }}" class="btn btn-sm btn-primary" title="Afficher">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('structures.edit', $structure->id) }}" class="btn btn-sm btn-warning" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('structures.destroy', $structure->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette structure ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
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
@endsection

{{-- CSS DataTables --}}
@push('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Init DataTables
            $('#structuresTable').DataTable();

            // Tooltips Bootstrap
            const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            tooltips.forEach(el => new bootstrap.Tooltip(el));
        });
    </script>
@endpush
