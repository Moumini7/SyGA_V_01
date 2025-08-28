<div>
    {{-- Filtres de recherche --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            🔎 Recherche avancée des structures
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <input wire:model.debounce.500ms="nom_structure" type="text" class="form-control" placeholder="Nom de la structure">
                </div>

                <div class="col-md-4">
                    <select wire:model="type_demande" class="form-select">
                        <option value="">-- Type de demande --</option>
                        <option value="Soutien">Soutien</option>
                        <option value="Formation">Formation</option>
                        <option value="Financement">Financement</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <select wire:model="categorie_juridique" class="form-select">
                        <option value="">-- Catégorie juridique --</option>
                        <option value="ONG">ONG</option>
                        <option value="Association">Association</option>
                        <option value="Coopérative">Coopérative</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <input wire:model="pays" type="text" class="form-control" placeholder="Pays">
                </div>

                <div class="col-md-4">
                    <input wire:model="region" type="text" class="form-control" placeholder="Région">
                </div>

                <div class="col-md-4">
                    <input wire:model="province" type="text" class="form-control" placeholder="Province">
                </div>

                <div class="col-md-4">
                    <input wire:model="zone_intervention" type="text" class="form-control" placeholder="Zone d'intervention">
                </div>

                <div class="col-md-4">
                    <input wire:model="partenaires" type="text" class="form-control" placeholder="Partenaires">
                </div>

                <div class="col-md-4">
                    <input wire:model="domaine_intervention" type="text" class="form-control" placeholder="Domaine d'intervention">
                </div>
            </div>
        </div>
    </div>

    {{-- Résultats --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Pays</th>
                    <th>Région</th>
                    <th>Province</th>
                    <th>Type demande</th>
                    <th>Cat. juridique</th>
                </tr>
            </thead>
            <tbody>
                @forelse($structures as $structure)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $structure->nom_structure }}</td>
                        <td>{{ $structure->pays }}</td>
                        <td>{{ $structure->region }}</td>
                        <td>{{ $structure->province }}</td>
                        <td>{{ $structure->type_demande }}</td>
                        <td>{{ $structure->categorie_juridique }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Aucune structure trouvée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $structures->links() }}
        </div>
    </div>
</div>
