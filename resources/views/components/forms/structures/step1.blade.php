<div class="form-step active">
    <h4>1️⃣ Identification</h4>

    <div class="row">
        <div class="col-md-12 mb-3">
            <label class="form-label">Nom de la structure</label>
            <input type="text" name="nom_structure" class="form-control @error('nom_structure') is-invalid @enderror"
                placeholder="Nom de la structure"
                value="{{ old('nom_structure', $structure->nom_structure ?? '') }}">

            @error('nom_structure')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>


        <div class="col-md-12 mb-3">
            <label class="form-label">Acronyme</label>
            <input type="text" name="acronyme" class="form-control" placeholder="Acronyme"
                value="{{ old('acronyme', $structure->acronyme ?? '') }}">
        </div>
    </div>

    <div class="row">
        {{-- Type de demande --}}
        <div class="col-md-4 mb-3">
            <label class="form-label">Type de demande</label>
            <select name="type_demande" id="type-demande" class="form-control">
                <option value="">-- Sélectionner --</option>

                <optgroup label="Renforcement et accompagnement">
                    <option value="formation" {{ old('type_demande', $structure->type_demande ?? '') == 'formation' ? 'selected' : '' }}>Formation / Renforcement de capacités</option>
                    <option value="appui_conseil" {{ old('type_demande', $structure->type_demande ?? '') == 'appui_conseil' ? 'selected' : '' }}>Appui-conseil / Accompagnement technique</option>
                    <option value="coaching" {{ old('type_demande', $structure->type_demande ?? '') == 'coaching' ? 'selected' : '' }}>Coaching / Mentorat</option>
                </optgroup>

                <optgroup label="Financement et partenariat">
                    <option value="subvention" {{ old('type_demande', $structure->type_demande ?? '') == 'subvention' ? 'selected' : '' }}>Demande de subvention</option>
                    <option value="partenariat" {{ old('type_demande', $structure->type_demande ?? '') == 'partenariat' ? 'selected' : '' }}>Partenariat stratégique</option>
                    <option value="reseautage" {{ old('type_demande', $structure->type_demande ?? '') == 'reseautage' ? 'selected' : '' }}>Mise en réseau / Connexion</option>
                </optgroup>

                <optgroup label="Expertise spécifique">
                    <option value="plaidoyer" {{ old('type_demande', $structure->type_demande ?? '') == 'plaidoyer' ? 'selected' : '' }}>Appui au plaidoyer</option>
                    <option value="diagnostic" {{ old('type_demande', $structure->type_demande ?? '') == 'diagnostic' ? 'selected' : '' }}>Étude / Diagnostic participatif</option>
                    <option value="communication" {{ old('type_demande', $structure->type_demande ?? '') == 'communication' ? 'selected' : '' }}>Appui en communication</option>
                    <option value="capitalisation" {{ old('type_demande', $structure->type_demande ?? '') == 'capitalisation' ? 'selected' : '' }}>Capitalisation d’expériences</option>
                    <option value="suivi_eval" {{ old('type_demande', $structure->type_demande ?? '') == 'suivi_eval' ? 'selected' : '' }}>Suivi-évaluation</option>
                </optgroup>

                <option value="autres" {{ old('type_demande', $structure->type_demande ?? '') == 'autres' ? 'selected' : '' }}>Autres</option>
            </select>
        </div>

        {{-- Catégorie juridique --}}
        <div class="col-md-4 mb-3">
            <label for="categorie-juridique" class="form-label">Catégorie juridique</label>
            <select name="categorie_juridique" id="categorie-juridique" class="form-control">
                <option value="">-- Sélectionner --</option>

                <optgroup label="Organisations à but non lucratif">
                    <option value="association" {{ old('categorie_juridique', $structure->categorie_juridique ?? '') == 'association' ? 'selected' : '' }}>Association</option>
                    <option value="ong" {{ old('categorie_juridique', $structure->categorie_juridique ?? '') == 'ong' ? 'selected' : '' }}>ONG nationale</option>
                    <option value="ongi" {{ old('categorie_juridique', $structure->categorie_juridique ?? '') == 'ongi' ? 'selected' : '' }}>ONG internationale</option>
                    <option value="fondation" {{ old('categorie_juridique', $structure->categorie_juridique ?? '') == 'fondation' ? 'selected' : '' }}>Fondation reconnue</option>
                    <option value="organisme_caritatif" {{ old('categorie_juridique', $structure->categorie_juridique ?? '') == 'organisme_caritatif' ? 'selected' : '' }}>Organisme caritatif</option>
                </optgroup>

                <optgroup label="Structures économiques et sociales">
                    <option value="cooperative" {{ old('categorie_juridique', $structure->categorie_juridique ?? '') == 'cooperative' ? 'selected' : '' }}>Coopérative</option>
                    <option value="groupement" {{ old('categorie_juridique', $structure->categorie_juridique ?? '') == 'groupement' ? 'selected' : '' }}>Groupement d’intérêt économique (GIE)</option>
                    <option value="entreprise_sociale" {{ old('categorie_juridique', $structure->categorie_juridique ?? '') == 'entreprise_sociale' ? 'selected' : '' }}>Entreprise sociale</option>
                </optgroup>

                <optgroup label="Autres statuts reconnus">
                    <option value="reseau_plateforme" {{ old('categorie_juridique', $structure->categorie_juridique ?? '') == 'reseau_plateforme' ? 'selected' : '' }}>Réseau / Plateforme d’OSC</option>
                    <option value="structure_traditionnelle" {{ old('categorie_juridique', $structure->categorie_juridique ?? '') == 'structure_traditionnelle' ? 'selected' : '' }}>Organisation communautaire / traditionnelle</option>
                    <option value="autres" {{ old('categorie_juridique', $structure->categorie_juridique ?? '') == 'autres' ? 'selected' : '' }}>Autres (à préciser)</option>
                </optgroup>
            </select>
        </div>

        {{-- Profil cible --}}
        <div class="col-md-4 mb-3">
            <label class="form-label">Profil cible</label>
            <select name="profil_cible" class="form-control" required>
                <option value="">-- Sélectionner --</option>
                @php
                    $profils = [
                        "Jeunes", "Femmes", "Hommes", "Enfants", "Personnes âgées", "Personnes vivant avec un handicap",
                        "Déplacés internes", "Réfugiés", "Communautés rurales", "Communautés urbaines",
                        "Groupes marginalisés", "Populations autochtones", "Personnes vivant avec le VIH/SIDA",
                        "Mixte", "Autres (à préciser)"
                    ];
                    $selectedProfil = old('profil_cible', $structure->profil_cible ?? '');
                @endphp
                @foreach($profils as $profil)
                    <option value="{{ $profil }}" {{ $selectedProfil == $profil ? 'selected' : '' }}>{{ $profil }}</option>
                @endforeach
            </select>
        </div>
    </div>
<div class="form-group">
    <label for="recepisse">Récépissé (PDF)</label>
    <div class="custom-file">
        <input type="file" class="custom-file-input" id="recepisse" name="recepisse" accept="application/pdf">
        <label class="custom-file-label" for="recepisse">Choisir un fichier</label>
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