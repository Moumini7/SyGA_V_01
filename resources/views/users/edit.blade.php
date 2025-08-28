@extends('layouts.app')

@section('content')
<div class="container">
        <div class="bg-primary text-white p-4 rounded mb-4 shadow-sm font-poppins">
        <h2 class="mb-0">
            <i class="fas fa-users"></i> Modifier l'utilisateur : {{ $user->name }}
        </h2>
    </div>

    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf @method('PUT')
        @include('users.form')
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
</div>
@endsection
