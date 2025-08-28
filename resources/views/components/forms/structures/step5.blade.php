<!-- resources/views/components/form/projets.blade.php -->

<div class="form-step">
    <h4>5️⃣ Projets</h4>

    {{-- Conteneur de tous les projets --}}
    <div id="projets-container">
        @php
            $projets = old('projets', $structure->projets_structure ?? []);
        @endphp

        @foreach ($projets as $index => $projet)
            <div class="projet-bloc border p-3 mb-3 rounded shadow-sm">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Type de projet</label>
                        <select name="projets[{{ $index }}][type]" class="form-control">
                            <option value="" disabled {{ empty($projet['type']) ? 'selected' : '' }}>-- Choisir un type --</option>
                            <option value="Realise" {{ ($projet['type'] ?? '') === 'Realise' ? 'selected' : '' }}>Réalisés</option>
                            <option value="En cours" {{ ($projet['type'] ?? '') === 'En cours' ? 'selected' : '' }}>En cours</option>
                            <option value="A venir" {{ ($projet['type'] ?? '') === 'A venir' ? 'selected' : '' }}>À venir</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Titre du projet</label>
                        <input 
                            type="text" 
                            name="projets[{{ $index }}][titre]" 
                            class="form-control" 
                            value="{{ $projet['titre'] ?? '' }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea 
                        name="projets[{{ $index }}][description]" 
                        class="form-control" 
                        rows="2">{{ $projet['description'] ?? '' }}</textarea>
                </div>

                {{-- Champ fichier PDF --}}
                <div class="form-group mb-3">
                    <label for="projets[${index}][rapport]">Rapport PDF (optionnel)</label>
                    <div class="custom-file">
                        <input 
                            type="file" 
                            class="custom-file-input" 
                            id="projets_rapport_${index}" 
                            name="projets[${index}][rapport]" 
                            accept="application/pdf">
                        <label class="custom-file-label" for="projets_rapport_${index}">Choisir un fichier</label>
                    </div>
                </div>


                <button type="button" class="btn btn-danger btn-sm remove-projet">❌ Retirer ce projet</button>
            </div>
        @endforeach
    </div>

    <button type="button" class="btn btn-primary btn-sm mt-2" id="add-projet">➕ Ajouter un projet</button>
</div>

<script>
    // Mise à jour dynamique du nom du fichier (AdminLTE style)
    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('custom-file-input')) {
            const fileName = e.target.files[0]?.name || "Choisir un fichier";
            e.target.nextElementSibling.innerText = fileName;
        }
    });
</script>

