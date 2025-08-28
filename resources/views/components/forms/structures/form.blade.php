{{-- Section principale --}}
<h5 class="fw-bold text-primary">Informations sur l’accompagnement</h5>

<div class="mb-3">
    <label for="structure_id">Structure</label>
    <select name="structure_id" class="form-control" required>
        <option value="">Sélectionner</option>
        @foreach ($structures as $structure)
            <option value="{{ $structure->id }}"
                {{ old('structure_id', $structureFormee->structure_id ?? '') == $structure->id ? 'selected' : '' }}>
                {{ $structure->nom_structure }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="programme">Programme</label>
    <select name="programme" class="form-control" required>
        <option value="">Sélectionner</option>
        @foreach (['CtGA', 'GfC'] as $programme)
            <option value="{{ $programme }}"
                {{ old('programme', $structureFormee->programme ?? '') == $programme ? 'selected' : '' }}>
                {{ $programme }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="type_formation">Type d'accompagnement</label>
    <select name="type_formation" class="form-control" required>
        <option value="">Sélectionner</option>
        @foreach (['MS', 'MRL', 'Recyclage', 'Cofinancement'] as $type)
            <option value="{{ $type }}"
                {{ old('type_formation', $structureFormee->type_formation ?? '') == $type ? 'selected' : '' }}>
                {{ $type }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="annee">Année</label>
    <input type="number" name="annee" class="form-control" 
           value="{{ old('annee', $structureFormee->annee ?? '') }}" required>
</div>

<hr class="my-4">

<h5 class="fw-bold text-primary">Projet mis en œuvre suite à l’accompagnement</h5>

<div class="mb-3">
    <label for="titre_projet">Titre du projet</label>
    <input type="text" name="titre_projet" class="form-control" 
           value="{{ old('titre_projet', $structureFormee->titre_projet ?? '') }}">
</div>

<div class="mb-3">
    <label for="description">Description du projet</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description', $structureFormee->description ?? '') }}</textarea>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="date_debut">Date de démarrage</label>
        <input type="date" name="date_debut" class="form-control" 
               value="{{ old('date_debut', $structureFormee->date_debut ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">
        <label for="domaine_projet" class="form-label">Domaine du projet</label>
        <select name="domaine_projet" class="form-control" required>
            <option value="">Sélectionner un domaine...</option>
            @foreach($domaines as $domaine)
                <option value="{{ $domaine->nom }}"
                    {{ old('domaine_projet', $structureFormee->domaine_projet ?? '') == $domaine->nom ? 'selected' : '' }}>
                    {{ $domaine->nom }}
                </option>
            @endforeach
        </select>
    </div>


    <div class="col-md-4 mb-3">
        <label for="zone_intervention">Zone d’intervention</label>
        <input type="text" name="zone_intervention" class="form-control" 
               value="{{ old('zone_intervention', $structureFormee->zone_intervention ?? '') }}">
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="beneficiaires">Nombre de bénéficiaires</label>
        <input type="number" name="beneficiaires" class="form-control" 
               placeholder="Ex : 120 (80 femmes, 40 hommes)" 
               value="{{ old('beneficiaires', $structureFormee->beneficiaires ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">
        <label for="montant_projet">Montant du projet</label>
        <input type="number" name="montant_projet" class="form-control" 
               placeholder="Ex : 1 200 000 FCFA" 
               value="{{ old('montant_projet', $structureFormee->montant_projet ?? '') }}">
    </div>

    <div class="col-md-4 mb-3">
        <label for="montant_mobilise">Apport local</label>
        <input type="number" name="montant_mobilise" class="form-control" 
               placeholder="Ex : 1 200 000 FCFA" 
               value="{{ old('montant_mobilise', $structureFormee->montant_mobilise ?? '') }}">
    </div>
</div>

<div class="form-group">
    <label for="rapport_pdf">Plan de mise en œuvre (PDF)</label>
    <div class="custom-file">
        <input type="file" class="custom-file-input" id="rapport_pdf" name="rapport_pdf" accept="application/pdf">
        <label class="custom-file-label" for="rapport_pdf">Choisir un fichier</label>
    </div>
</div>

<div class="row">
    <div class="col-12 text-end mt-4">
        <button type="submit" class="btn btn-primary">
            {{ $formMode === 'edit' ? 'Mettre à jour' : 'Enregistrer' }}
        </button>
    </div>
</div>
</div>
<script>
    // Affiche le nom du fichier dans le label (AdminLTE style)
    document.querySelector('.custom-file-input').addEventListener('change', function (e) {
        const fileName = e.target.files[0]?.name || "Choisir un fichier";
        e.target.nextElementSibling.innerText = fileName;
    });
</script>