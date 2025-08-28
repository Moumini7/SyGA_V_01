<!-- resources/views/components/form/objectifs-mission-domaines.blade.php -->

<div class="form-step">
    <h4>4️⃣ Axes Stratégiques et Partenariats</h4>

    <!-- Bloc encadré Objectifs à Zone d’intervention -->
    <div class="p-3 mb-4 border rounded" style="border-color: #007bff;">
        <h5>Axes Stratégiques</h5>
        <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Objectifs</label>
            <textarea 
                name="objectifs" 
                class="form-control" 
                rows="2" 
                placeholder="Décrire les objectifs de la structure">{{ old('objectifs', $structure->objectifs ?? '') }}</textarea>
        </div>        
        <div class="col-md-4 mb-3">
            <label class="form-label">Mission</label>
            <textarea 
                name="mission" 
                class="form-control" 
                rows="2" 
                placeholder="Décrire la mission">{{ old('mission', $structure->mission ?? '') }}</textarea>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Vision</label>
            <textarea 
                name="vision" 
                class="form-control" 
                rows="2" 
                placeholder="Décrire la vision">{{ old('vision', $structure->vision ?? '') }}</textarea>
        </div>
        </div>

        <div class="row">
        <div class="col-md-6 mb-3">
            <label for="domaine-select" class="form-label fw-bold">Domaines d’intervention</label>
            <div class="d-flex gap-2">
                <select class="form-select" id="domaine-select" style="width: 80%;">
                    <option value="">-- Choisir un domaine --</option>
                    @foreach($domaines as $domaine)
                        <option value="{{ $domaine->nom }}">{{ $domaine->nom }}</option>
                    @endforeach
                </select>
                <button type="button" id="add-domaine" class="btn btn-primary" style="margin-left: 15px;" >Ajouter</button>
            </div>
        </div>


            <div class="col-md-6 mb-3">
                {{-- Zone d’affichage des domaines sélectionnés --}}
                <label class="form-label fw-bold">Domaines sélectionnés</label>
                <div id="domaines-container" class="d-flex flex-wrap gap-2"></div>

                {{-- Inputs cachés pour envoi au backend --}}
                <div id="domaines-hidden-inputs" style="margin: 15px;"></div>
            </div>
        </div>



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
        <div class="mb-3 col-md-4">
            <label for="exp_mobilisation_ressources" class="form-label">Expérience dans la mobilisation des ressources</label>
            <textarea 
                name="exp_mobilisation_ressources" 
                id="exp_mobilisation_ressources" 
                class="form-control" 
                rows="2" 
                placeholder="Décrire l'expérience">{{ old('exp_mobilisation_ressources', $structure->exp_mobilisation_ressources ?? '') }}</textarea>
        </div>
        <div class="mb-3 col-md-4">
            <label for="exp_mobilisation_soutien" class="form-label">Expérience dans la mobilisation du soutien</label>
            <textarea 
                name="exp_mobilisation_soutien" 
                id="exp_mobilisation_soutien" 
                class="form-control" 
                rows="2" 
                placeholder="Décrire l'expérience">{{ old('exp_mobilisation_soutien', $structure->exp_mobilisation_soutien ?? '') }}</textarea>
        </div>

        <div class="mb-3 col-md-4">
            <label for="autre_experiences" class="form-label">Autres expériences</label>
            <textarea 
                name="autre_experiences" 
                id="autre_experiences" 
                class="form-control" 
                rows="2" 
                placeholder="Décrire d'autres expériences pertinentes">{{ old('autre_experiences', $structure->autre_experiences ?? '') }}</textarea>
        </div>
    </div>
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

</div>
