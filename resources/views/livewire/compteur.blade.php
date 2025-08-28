<div class="container-fluid pb-5 mb-5">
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
</div>
