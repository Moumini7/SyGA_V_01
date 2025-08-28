<div class="form-step">
    <h4>3️⃣ Contact et adresses</h4>

    <div style="border: 1px solid #ccc; padding: 20px; margin-bottom: 30px; border-radius: 6px;">
        <h5>Informations de la structure</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="adresse" class="form-label">Adresse</label>
                <input 
                    type="text" 
                    name="adresse" 
                    id="adresse" 
                    class="form-control" 
                    placeholder="Adresse"
                    value="{{ old('adresse', isset($structure) ? $structure->adresse : '') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="site_web" class="form-label">Site web</label>
                <input 
                    type="url" 
                    name="site_web" 
                    id="site_web" 
                    class="form-control @error('site_web') is-invalid @enderror" 
                    placeholder="https://www.exemple.com"
                    pattern="https?://.+" 
                    value="{{ old('site_web', isset($structure) ? $structure->site_web : '') }}"
                >
                <small class="form-text text-muted">
                    Veuillez entrer l’URL complète (ex. : <code>https://votresite.org</code>)
                </small>
                @error('site_web')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="mb-3 col-md-6">
                <label for="telephone" class="form-label">Téléphone</label>
                <input 
                    type="tel" 
                    name="telephone" 
                    id="telephone" 
                    class="form-control" 
                    placeholder="+221 00 123 45 67"
                    value="{{ old('telephone', isset($structure) ? $structure->telephone : '') }}">
            </div>

            <div class="mb-3 col-md-6">
                <label for="email" class="form-label">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    class="form-control" 
                    placeholder="exemple@mail.com"
                    value="{{ old('email', isset($structure) ? $structure->email : '') }}">
            </div>
        </div>

    </div>

    <div style="border: 1px solid #ccc; padding: 20px; border-radius: 6px;">
        <h5>Informations du premier responsable</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="responsable_nom" class="form-label">Nom du premier responsable</label>
                <input 
                    type="text" 
                    name="responsable_nom" 
                    id="responsable_nom" 
                    class="form-control" 
                    placeholder="Nom complet"
                    value="{{ old('responsable_nom', isset($structure) ? $structure->responsable_nom : '') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="responsable_fonction" class="form-label">Fonction du premier responsable</label>
                <input 
                    type="text" 
                    name="responsable_fonction" 
                    id="responsable_fonction" 
                    class="form-control" 
                    placeholder="Fonction"
                    value="{{ old('responsable_fonction', isset($structure) ? $structure->responsable_fonction : '') }}">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="responsable_telephone" class="form-label">Téléphone du premier responsable</label>
                <input 
                    type="tel" 
                    name="responsable_telephone" 
                    id="responsable_telephone" 
                    class="form-control" 
                    placeholder="+221 00 123 45 67"
                    value="{{ old('responsable_telephone', isset($structure) ? $structure->responsable_telephone : '') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="responsable_email" class="form-label">Mail du premier responsable</label>
                <input 
                    type="email" 
                    name="responsable_email" 
                    id="responsable_email" 
                    class="form-control" 
                    placeholder="exemple@mail.com"
                    value="{{ old('responsable_email', isset($structure) ? $structure->responsable_email : '') }}">
            </div>
        </div>
    </div>
</div>
