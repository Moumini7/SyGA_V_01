@extends('layouts.app')

@section('title', 'Nouvelle Histoire')

@section('content')
<div style="margin-top: 50px;"></div>



<div class="container mt-2">
<div class="mb-3 d-flex justify-content-end">
    <a href="{{ route('histoires.index') }}" class="btn btn-primary">
        <i class="fas fa-list"></i> Liste des histoires
    </a>
</div>
    <div class="card  rounded">
        <div class="card-header bg-primary text-white">
            <h4><i class="fas fa-plus-circle"></i> Soumettre une histoire à succès</h4>
        </div>
        <div class="card-body">

        @if (session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: @json(session('success')),
                        showConfirmButton: false,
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

            <form action="{{ route('histoires.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" name="titre" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Auteur</label>
                    <input type="text" name="auteur" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contenu</label>
                    <textarea name="contenu" rows="5" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Photo</label>
                    <input type="file" name="photo" class="form-control">
                </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>

            </form>
        </div>
    </div>
</div>
@endsection
@push('css')

@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endpush