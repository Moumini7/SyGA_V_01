@props(['pays', 'structure'])

<div class="form-step">
    <h4>2️⃣ Informations générales</h4>

    {{-- Ligne 1 : Date de création + Pays --}}
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="date_creation" class="form-label">Date de création</label>
            <input 
                type="date" 
                name="date_creation" 
                id="date_creation" 
                class="form-control" 
                placeholder="JJ/MM/AAAA"
                value="{{ old('date_creation', $structure->date_creation ?? '') }}">
        </div>

        <div class="col-md-6 mb-3">
            <label for="pays" class="form-label">Pays</label>
            <select name="pays" id="pays" class="form-control" required>
                <option value="">-- Sélectionnez un pays --</option>
                @foreach($pays as $p)
                    <option value="{{ $p->nom }}"
                        {{ old('pays', $structure->pays ?? 'Burkina Faso') === $p->nom ? 'selected' : '' }}>
                        {{ $p->nom }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Ligne 2 : Région + Province --}}
    <div class="row">
        <div class="col-md-12 mb-3">
            <label for="region" class="form-label">Région</label>
            <select name="region" id="region" class="form-control" {{ (old('pays', $structure->pays ?? '') === 'Burkina Faso') ? '' : 'disabled' }}>
                <option value="">-- Sélectionnez une région --</option>
                @php
                    $regions_bf = [
                        'Bankui', 'Djôrô', 'Goulmou', 'Guiriko', 'Kadiogo', 'Kuilsé',
                        'Liptako', 'Nando', 'Nakambé', 'Nazinon', 'Oubri', 'Sirba',
                        'Soum', 'Tannounyan', 'Tapoa', 'Sourou', 'Yaadga'
                    ];
                @endphp
                @foreach($regions_bf as $region)
                    <option value="{{ $region }}"
                        {{ old('region', $structure->region ?? '') === $region ? 'selected' : '' }}>
                        {{ $region }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-12 mb-3">
            <label for="province" class="form-label">Province</label>
            <select name="province" id="province" class="form-control" {{ (old('pays', $structure->pays ?? '') === 'Burkina Faso') ? '' : 'disabled' }}>
                <option value="">-- Sélectionnez une province --</option>
                {{-- Options injectées via JS --}}
            </select>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const provincesByRegion = {
        "Bankui": ["Balé", "Banwa", "Kossi", "Mouhoun", "Nayala", "Sourou"],
        "Djôrô": ["Bougouriba", "Ioba", "Noumbiel", "Poni"],
        "Goulmou": ["Gnagna", "Gourma", "Komondjari", "Kompienga", "Tapoa"],
        "Guiriko": ["Houet", "Kénédougou", "Tuy"],
        "Kadiogo": ["Kadiogo"],
        "Kuilsé": ["Bam", "Namentenga", "Sanmatenga"],
        "Liptako": ["Oudalan", "Séno", "Soum", "Yagha"],
        "Nando": ["Boulkiemdé", "Sanguié", "Sissili", "Ziro"],
        "Nakambé": ["Boulgou", "Koulpélogo", "Kouritenga"],
        "Nazinon": ["Bazèga", "Nahouri", "Zoundwéogo"],
        "Oubri": ["Ganzourgou", "Kourwéogo", "Oubritenga"],
        "Sirba": ["(Nom à confirmer – inclut une nouvelle province)"],
        "Soum": ["Soum"],
        "Tannounyan": ["Comoé", "Léraba"],
        "Tapoa": ["Tapoa"],
        "Sourou": ["Sourou"],
        "Yaadga": ["Loroum", "Passoré", "Yatenga", "Zondoma"]
    };

    const regionSelect = document.getElementById('region');
    const provinceSelect = document.getElementById('province');
    const paysSelect = document.getElementById('pays');

    const selectedRegion = "{{ old('region', $structure->region ?? '') }}";
    const selectedProvince = "{{ old('province', $structure->province ?? '') }}";

    function populateProvinces(region) {
        provinceSelect.innerHTML = '<option value="">-- Sélectionnez une province --</option>';
        if (provincesByRegion[region]) {
            provincesByRegion[region].forEach(function (province) {
                const option = document.createElement('option');
                option.value = province;
                option.textContent = province;
                if (province === selectedProvince) {
                    option.selected = true;
                }
                provinceSelect.appendChild(option);
            });
        }
    }

    function toggleRegionProvince(pays) {
        const isBurkinaFaso = pays?.trim().toLowerCase() === 'burkina faso';

        regionSelect.disabled = !isBurkinaFaso;
        provinceSelect.disabled = !isBurkinaFaso;

        if (!isBurkinaFaso) {
            regionSelect.selectedIndex = 0;
            provinceSelect.innerHTML = '<option value="">-- Sélectionnez une province --</option>';
        } else {
            // Repeuple si une région est déjà sélectionnée
            if (selectedRegion) {
                regionSelect.value = selectedRegion;
                populateProvinces(selectedRegion);
            }
        }
    }

    // Initialisation
    toggleRegionProvince(paysSelect.value);

    paysSelect.addEventListener('change', function () {
        toggleRegionProvince(this.value);
    });

    regionSelect.addEventListener('change', function () {
        if (!regionSelect.disabled) {
            populateProvinces(this.value);
        }
    });

});
</script>
@endpush
@endonce

