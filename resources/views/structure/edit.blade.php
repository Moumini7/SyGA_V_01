@extends('layouts.app')

@section('content')
<div class="container-fluid mt-5 pb-5">

    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">
                <i class="fas fa-building text-primary me-2"></i> <strong>Modifier la structure : {{ $structure->acronyme }}</strong>
            </h1>
            <p class="text-muted mb-0">{{ $structure->nom_structure }}</p>
        </div>
        <a href="{{ route('structures.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour à la liste
        </a>
    </div>

    <fieldset class="border p-3 rounded mb-5 shadow-sm font-poppins bg-white">

    {{-- Indicateur d’étapes --}}
    <div class="step-indicator mb-4 d-flex justify-content-between">
        <div class="step active" id="step-1">1. Identification</div>
        <div class="step" id="step-2">2. Infos générales</div>
        <div class="step" id="step-3">3. Contact</div>
        <div class="step" id="step-4">4. Axes Stratégiques</div>
        <div class="step" id="step-5">5. Projets</div>
    </div>

    {{-- Formulaire multi-étapes --}}
    <form action="{{ route('structures.update', $structure->id) }}" method="POST" id="multiStepForm" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('components.forms.structures.step1', ['structure' => $structure])
        @include('components.forms.structures.step2', ['structure' => $structure, 'pays'=> $pays])
        @include('components.forms.structures.step3', ['structure' => $structure])
        @include('components.forms.structures.step6', ['structure' => $structure, 'domaines' => $domaines])
        @include('components.forms.structures.step5', ['structure' => $structure])

        {{-- Navigation --}}
        <div class="mt-4 d-flex justify-content-between">
            <button type="button" class="btn btn-secondary" id="prevStep">⬅️ Précédent</button>
            <button type="button" class="btn btn-primary" id="nextStep">Suivant ➡️</button>
            <button type="submit" class="btn btn-success d-none" id="submitBtn">Mettre à jour ✅</button>
        </div>
    </form>
    </fieldset>
</div>
@endsection

{{-- Poussée CSS --}}
@push('css')
<style>
    .step-indicator {
        gap: 10px;
    }

    .step-indicator .step {
        flex: 1;
        padding: 10px;
        text-align: center;
        border-bottom: 3px solid #ddd;
        cursor: default;
        user-select: none;
        font-weight: 500;
        color: #666;
    }

    .step-indicator .step.active {
        border-color: #0d6efd;
        color: #0d6efd;
        font-weight: 700;
    }
</style>
@endpush

{{-- Poussée JS --}}
@push('js')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // --- Gestion SweetAlert ---
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Succès',
                text: @json(session('success')),
                showConfirmButton: false,
                timer: 3000
            });
        @elseif (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Erreur',
                text: @json(session('error')),
                showConfirmButton: true
            });
        @elseif ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Erreur de validation',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                showConfirmButton: true
            });
        @endif

        // --- Navigation étapes ---
        const steps = document.querySelectorAll('.form-step');
        const prevBtn = document.getElementById('prevStep');
        const nextBtn = document.getElementById('nextStep');
        const submitBtn = document.getElementById('submitBtn');
        const stepIndicators = document.querySelectorAll('.step-indicator .step');
        let currentStep = 0;

        function showStep(index) {
            steps.forEach((step, i) => {
                step.style.display = i === index ? 'block' : 'none';
            });
            prevBtn.style.display = index === 0 ? 'none' : 'inline-block';
            nextBtn.style.display = index === steps.length - 1 ? 'none' : 'inline-block';
            submitBtn.classList.toggle('d-none', index !== steps.length - 1);
            updateStepIndicator(index);
        }

        function updateStepIndicator(index) {
            stepIndicators.forEach((step, i) => {
                step.classList.toggle('active', i === index);
            });
        }

        prevBtn.addEventListener('click', () => {
            if (currentStep > 0) {
                currentStep--;
                showStep(currentStep);
            }
        });

        nextBtn.addEventListener('click', () => {
            if (currentStep < steps.length - 1) {
                currentStep++;
                showStep(currentStep);
            }
        });

        showStep(currentStep);

        // --- Projets dynamiques ---
        let projetIndex = {{ count(old('projets', $structure->projets ?? [])) }};
        const container = document.getElementById('projets-container');
        const addProjetBtn = document.getElementById('add-projet');

        function createProjetBloc(index) {
            const bloc = document.createElement('div');
            bloc.className = 'projet-bloc border p-3 mb-3';

            bloc.innerHTML = `
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Type de projet</label>
                        <select name="projets[${index}][type]" class="form-control">
                            <option value="" selected disabled>-- Choisir un type --</option>
                            <option value="Realise">Réalisés</option>
                            <option value="En cours">En cours</option>
                            <option value="A venir">À venir</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Titre du projet</label>
                        <input type="text" name="projets[${index}][titre]" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="projets[${index}][description]" class="form-control" rows="2"></textarea>
                </div>

                <button type="button" class="btn btn-danger btn-sm remove-projet">❌ Retirer ce projet</button>
            `;

            bloc.querySelector('.remove-projet').addEventListener('click', () => {
                bloc.remove();
            });

            return bloc;
        }

        if (addProjetBtn && container) {
            addProjetBtn.addEventListener('click', () => {
                const newBloc = createProjetBloc(projetIndex);
                container.appendChild(newBloc);
                projetIndex++;
            });

            container.querySelectorAll('.remove-projet').forEach(button => {
                button.addEventListener('click', function () {
                    this.closest('.projet-bloc').remove();
                });
            });
        }
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const provincesByRegion = {
            "Boucle du Mouhoun": ["Banwa", "Kossi", "Mouhoun", "Nayala", "Sourou"],
            "Cascades": ["Comoé", "Léraba"],
            "Centre": ["Kadiogo"],
            "Centre-Est": ["Boulgou", "Koulpélogo", "Kouritenga"],
            "Centre-Nord": ["Bam", "Namentenga", "Sanmatenga"],
            "Centre-Ouest": ["Boulkiemdé", "Sanguié", "Sissili", "Ziro"],
            "Centre-Sud": ["Bazèga", "Nahouri", "Zoundwéogo"],
            "Est": ["Gnagna", "Gourma", "Komondjari", "Kompienga", "Tapoa"],
            "Hauts-Bassins": ["Houet", "Kénédougou", "Tuy"],
            "Nord": ["Loroum", "Passoré", "Yatenga", "Zondoma"],
            "Plateau-Central": ["Ganzourgou", "Kourwéogo", "Oubritenga"],
            "Sahel": ["Oudalan", "Séno", "Soum", "Yagha"],
            "Sud-Ouest": ["Bougouriba", "Ioba", "Noumbiel", "Poni"]
        };

        const regionSelect = document.getElementById('region');
        const provinceSelect = document.getElementById('province');
        const paysSelect = document.getElementById('pays');

        function populateProvinces(region) {
            provinceSelect.innerHTML = '<option value="">-- Sélectionnez une province --</option>';
            if (provincesByRegion[region]) {
                provincesByRegion[region].forEach(function (province) {
                    const option = document.createElement('option');
                    option.value = province;
                    option.textContent = province;
                    provinceSelect.appendChild(option);
                });
            }
        }

        function toggleRegionProvince(pays) {
            const isBurkinaFaso = pays.trim().toLowerCase() === 'burkina faso';

            regionSelect.disabled = !isBurkinaFaso;
            provinceSelect.disabled = !isBurkinaFaso;

            if (!isBurkinaFaso) {
                regionSelect.selectedIndex = 0;
                provinceSelect.innerHTML = '<option value="">-- Sélectionnez une province --</option>';
            } else {
                // Recharge les provinces si une région est déjà choisie
                const selectedRegion = regionSelect.value;
                if (selectedRegion) {
                    populateProvinces(selectedRegion);

                    // Sélectionner province si existante
                    const selectedProvince = "{{ old('province', $structure->province ?? '') }}";
                    for (const option of provinceSelect.options) {
                        if (option.value === selectedProvince) {
                            option.selected = true;
                            break;
                        }
                    }
                }
            }
        }

        // Initialisation au chargement
        toggleRegionProvince(paysSelect.value);

        // Mise à jour si changement de pays
        paysSelect.addEventListener('change', function () {
            toggleRegionProvince(this.value);
        });

        // Mise à jour des provinces quand on change de région (si Burkina)
        regionSelect.addEventListener('change', function () {
            if (!regionSelect.disabled) {
                populateProvinces(this.value);
            }
        });
    });
</script>
@endpush
