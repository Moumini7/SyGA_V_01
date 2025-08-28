<div class="col-md-4 mb-3">
    <label for="pays" class="form-label">Pays</label>
    <select name="pays" id="pays" class="form-select" required>
        <option value="">-- Sélectionnez un pays --</option>
        @foreach($pays as $p)
            <option value="{{ $p->nom }}"
                {{ old('pays', $structure->pays ?? '') == $p->nom ? 'selected' : '' }}>
                {{ $p->nom }}
            </option>
        @endforeach
    </select>
</div>
