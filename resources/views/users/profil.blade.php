@extends('layouts.app')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">
                <i class="fas fa-clipboard-check text-primary me-2"></i> <strong>Profil d'utilisateur</strong>
            </h1>
            <p class="text-muted mb-0">Modification mes informations personnelles</p>
        </div>
    </div>

<div class="container-fluid py-4">

    {{-- Titre --}}
    <fieldset class="border p-3 rounded mb-5 shadow-sm font-poppins bg-white">

    <form action="{{ route('profil.update') }}" method="POST">
        @csrf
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

        <div class="mb-3">
            <label for="name" class="form-label">Nom</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Adresse email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required readonly>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Nouveau mot de passe (laisser vide si inchangé)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirmation mot de passe</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
    </fieldset>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endpush
