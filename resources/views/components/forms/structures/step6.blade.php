<div class="form-step">
    <h4>5️⃣ Axes Stratégiques</h4>
    
     <!-- Bloc encadré Objectifs à Zone d’intervention -->
    <div class="p-3 mb-4 border rounded" style="border-color: #007bff;">
        <div class="mb-3">
            <label class="form-label">Objectifs</label>
            <textarea 
                name="objectifs" 
                class="form-control" 
                rows="2" 
                placeholder="Décrire les objectifs de la structure">{{ old('objectifs', $structure->objectifs ?? '') }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Mission</label>
                <textarea 
                    name="mission" 
                    class="form-control" 
                    rows="2" 
                    placeholder="Décrire la mission">{{ old('mission', $structure->mission ?? '') }}</textarea>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Vision</label>
                <textarea 
                    name="vision" 
                    class="form-control" 
                    rows="2" 
                    placeholder="Décrire la vision">{{ old('vision', $structure->vision ?? '') }}</textarea>
            </div>
        </div>

    <label for="domaine-select" class="block text-gray-700 font-bold mb-2">Domaines d’intervention</label>

    <!-- Sélection -->
    <div class="row">
        <div class="col-md-6 mb-3">
            <select id="domaine-select" class="form-select flex-1 border rounded p-2" style="width: 80%;">
                <option value="">-- Choisissez un domaine --</option>
                @foreach($domaines as $domaine)
                    <option value="{{ $domaine->nom }}">{{ $domaine->nom }}</option>
                @endforeach
            </select>
            <button type="button" id="add-domaine" class="btn btn-primary" style="margin-left: 15px;" >Ajouter</button>

        </div>

        <!-- Domaines sélectionnés -->
        @php
            // On récupère les ID depuis old() s’ils existent (en cas d'erreur après soumission)
            // Sinon on prend les domaines enregistrés en base (relation Eloquent)
            $domainesSelectionnes = old('domaines', $structure->domaines_structure->pluck('nom_domaine')->toArray());

        @endphp

        <div id="domaines-container" class="flex flex-wrap gap-2 mb-2">
            @foreach($domainesSelectionnes as $nom)
                <span class="d-inline-flex align-items-center bg-warning text-light px-3 py-2" 
                    style="margin: 4px; border-radius: 12px; font-weight: 400; font-size: 1rem;" 
                    data-nom="{{ $nom }}">
                    <span>{{ $nom }}</span>

                    <button type="button" 
                            class="ms-3 text-red fw-bold border-0 bg-transparent remove-domaine" 
                            style="cursor: pointer; font-size: 1.3rem; line-height: 1;" 
                            data-nom="{{ $nom }}" 
                            aria-label="Supprimer {{ $nom }}">
                        &times;
                    </button>
                </span>
                <input type="hidden" name="domaines[]" value="{{ $nom }}" data-nom="{{ $nom }}">
            @endforeach
        </div>
    </div>

    <!-- Pour les champs cachés dynamiques -->
    <div id="domaines-hidden-inputs"></div>

    
        <div class="mb-3">
            <label class="form-label">Zone d’intervention</label>
            <select name="zone_intervention" class="form-control">
                <option value="" disabled {{ old('zone_intervention', $structure->zone_intervention ?? '') == '' ? 'selected' : '' }}>-- Choisir une zone --</option>
                <option value="Rurale" {{ old('zone_intervention', $structure->zone_intervention ?? '') == 'Rurale' ? 'selected' : '' }}>Rurale</option>
                <option value="Nationale" {{ old('zone_intervention', $structure->zone_intervention ?? '') == 'Nationale' ? 'selected' : '' }}>Nationale</option>
                <option value="Internationale" {{ old('zone_intervention', $structure->zone_intervention ?? '') == 'Internationale' ? 'selected' : '' }}>Internationale</option>
            </select>
        </div>
    </div>

    <!-- Bloc Expérience et Partenariat -->
<div class="p-3 my-4 border rounded" style="border-color: #007bff;"> 
    <h5>Expérience et Partenariat</h5>

    {{-- Partenaires + Exp. mobilisation ressources --}}
    <div class="row">
        <div class="mb-3 col-md-6">
            <label for="partenaires" class="form-label">Partenaires</label>
            <textarea 
                name="partenaires" 
                id="partenaires" 
                class="form-control" 
                rows="2" 
                placeholder="Lister les partenaires">{{ old('partenaires', $structure->partenaires ?? '') }}</textarea>
        </div>

        <div class="mb-3 col-md-6">
            <label for="exp_mobilisation_ressources" class="form-label">Expérience dans la mobilisation des ressources</label>
            <textarea 
                name="exp_mobilisation_ressources" 
                id="exp_mobilisation_ressources" 
                class="form-control" 
                rows="2" 
                placeholder="Décrire l'expérience">{{ old('exp_mobilisation_ressources', $structure->exp_mobilisation_ressources ?? '') }}</textarea>
        </div>
    </div>

    {{-- Exp. soutien + Autres expériences --}}
    <div class="row">
        <div class="mb-3 col-md-6">
            <label for="exp_mobilisation_soutien" class="form-label">Expérience dans la mobilisation du soutien</label>
            <textarea 
                name="exp_mobilisation_soutien" 
                id="exp_mobilisation_soutien" 
                class="form-control" 
                rows="2" 
                placeholder="Décrire l'expérience">{{ old('exp_mobilisation_soutien', $structure->exp_mobilisation_soutien ?? '') }}</textarea>
        </div>

        <div class="mb-3 col-md-6">
            <label for="autre_experiences" class="form-label">Autres expériences</label>
            <textarea 
                name="autre_experiences" 
                id="autre_experiences" 
                class="form-control" 
                rows="2" 
                placeholder="Décrire d'autres expériences pertinentes">{{ old('autre_experiences', $structure->autre_experiences ?? '') }}</textarea>
        </div>
    </div>

    {{-- Attentes --}}
    <div class="mb-3">
        <label for="attentes" class="form-label">Attentes</label>
        <textarea 
            name="attentes" 
            id="attentes" 
            class="form-control" 
            rows="2" 
            placeholder="Décrire les attentes">{{ old('attentes', $structure->attentes ?? '') }}</textarea>
    </div>
</div>
</div>


<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('domaine-select');
    const addButton = document.getElementById('add-domaine');
    const container = document.getElementById('domaines-container');
    const hiddenInputs = document.getElementById('domaines-hidden-inputs');

    addButton.addEventListener('click', () => {
        const selectedOption = select.options[select.selectedIndex];
        const id = selectedOption.value;
        const nom = selectedOption.text;

        if (!id) {
            Swal.fire({
                icon: 'info',
                title: 'Sélection requise',
                text: 'Veuillez sélectionner un domaine avant d’ajouter.',
                timer: 2500,
                timerProgressBar: true,
                showConfirmButton: false
            });
            return;
        }

        if (container.querySelector(`[data-id="${id}"]`)) {
            Swal.fire({
                icon: 'warning',
                title: 'Attention',
                text: `Le domaine "${nom}" est déjà ajouté.`,
                timer: 2500,
                timerProgressBar: true,
                showConfirmButton: false
            });
            return;
        }

        // Création du badge
        const badge = document.createElement('div');
        badge.className = 'badge bg-warning text-light align-items-center px-3 py-2 d-inline-flex';
        badge.style.margin = '4px';
        badge.style.borderRadius = '12px';
        badge.style.fontWeight = '400';
        badge.style.fontSize = '1rem';

        badge.setAttribute('data-id', id);

        badge.innerHTML = `
            <span>${nom}</span>
            <button 
                type="button" 
                class="ms-3 text-red fw-bold border-0 bg-transparent remove-domaine" 
                style="cursor:pointer; font-size:1.3rem; line-height:1;" 
                data-id="${id}" 
                aria-label="Supprimer ${nom}">
                &times;
            </button>
        `;

        container.appendChild(badge);

        // Ajout du champ hidden
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'domaines[]';
        input.value = id;
        input.setAttribute('data-id', id);
        hiddenInputs.appendChild(input);
    });

    // Suppression d’un domaine
    container.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-domaine')) {
            const id = e.target.getAttribute('data-id');
            // Supprimer le badge
            e.target.parentElement.remove();
            // Supprimer l’input caché correspondant
            const input = hiddenInputs.querySelector(`input[data-id="${id}"]`);
            if (input) input.remove();
        }
    });
});
</script>

