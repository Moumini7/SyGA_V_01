@extends('layouts.app')

@section('content')
<div class="container-fluid my-5">

        <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">
                <i class="fas fa-building text-primary me-2"></i> <strong>Détail du suivi du {{ \Carbon\Carbon::parse($suivi->date_suivi)->format('d/m/Y') }}</strong>
            </h1>
        </div>
        <a href="{{ route('suivis.create') }}" class="btn btn-secondary">
            <i class="fas fa-plus-circle me-1"></i> Ajouter un suivis
        </a>
    </div>

  {{-- Contenu du suivi --}}
<div class="row g-4">

    @php
        $cards = [
            ['title' => '✅ Actions réalisées', 'content' => $suivi->action_realisee, 'bg' => 'bg-success', 'text' => 'text-white'],
            ['title' => '🎯 Résultats observés', 'content' => $suivi->resultat_suivi, 'bg' => 'bg-info', 'text' => 'text-white'],
            ['title' => '⚠️ Difficultés rencontrées', 'content' => $suivi->difficulte_rencontree, 'bg' => 'bg-warning', 'text' => 'text-dark'],
            ['title' => '💡 Solutions proposées', 'content' => $suivi->solution_proposee, 'bg' => 'bg-light', 'text' => 'text-dark'],
            ['title' => '🗣️ Suggestions des bénéficiaires', 'content' => $suivi->suggestion_proposee, 'bg' => 'bg-secondary', 'text' => 'text-white'],
            ['title' => '📝 Recommandations du suiveur', 'content' => $suivi->suggestion_suiveur, 'bg' => 'bg-dark', 'text' => 'text-white'],
        ];
    @endphp

    @foreach ($cards as $card)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header {{ $card['bg'] }} {{ $card['text'] }} fw-semibold">
                    {{ $card['title'] }}
                </div>
                <div class="card-body text-muted">
                    {{ $card['content'] ?? '—' }}
                </div>
            </div>
        </div>
    @endforeach

</div>

{{-- Boutons d'action --}}
<div class="mt-5 d-flex justify-content-between align-items-center">
    <a href="{{ route('structures-formees.show', $suivi->structure_formee_id) }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Retour au projet
    </a>
    <a href="{{ route('suivis.edit', $suivi->id) }}" class="btn btn-warning">
        <i class="fas fa-edit me-1"></i> Modifier ce suivi
    </a>
</div>

@endsection
