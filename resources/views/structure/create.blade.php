@extends('layouts.app')

@section('title', 'Enregistrer structure')

{{-- Entete Tableau de bord --}}

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <div>
            <h1 class="h3 fw-bold text-dark m-0">
                <i class="fas fa-building text-primary me-2"></i> <strong>Enregistrer une structure</strong>
            </h1>
            <p class="text-muted mb-0">Documentez les informations des structures.</p>
        </div>
        <a href="{{ route('structures.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour à la liste
        </a>
    </div>

<div class="container-fluid pb-5 mb-5">
    {{-- Début formulaire --}}

<fieldset class="border p-3 rounded mb-5 shadow-sm font-poppins bg-white">
<div class="step-indicator">
  @php
    $steps = [
      1 => 'Identification',
      2 => 'Infos générales',
      3 => 'Contact',
      4 => 'Axes Stratégiques',
      5 => 'Projets',
    ];
  @endphp

  @foreach ($steps as $num => $label)
    <div class="step" id="step-{{ $num }}" data-step="{{ $num }}">
      <span class="step-icon">
        {{-- Par défaut numéro, la coche sera ajoutée par JS pour les étapes complétées --}}
        <span class="step-number">{{ $num }}</span>
      </span>
      <span class="step-label">{{ $label }}</span>
    </div>
  @endforeach
</div>


    <form id="multiStepForm" method="POST" action="{{ route('structures.store') }}" enctype="multipart/form-data">
        @csrf

        @if (session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: @json(session('success')),
                        showConfirmButton: false,
                        timer: 3000
                    });
                });
            </script>
        @elseif (session('error'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: @json(session('error')),
                        showConfirmButton: true
                    });
                });
            </script>
        @elseif ($errors->any())
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur de validation',
                        html: `{!! implode('<br>', $errors->all()) !!}`,
                        showConfirmButton: true
                    });
                });
            </script>
        @endif
        {{-- Champs cachés pour les domaines --}}

        <!-- Étape 1 -->
            <x-forms.structures.step1 :structure="$structure ?? null" />
        <!-- Étape 1 -->
        
        <!-- Étape 2 -->
            <x-forms.structures.step2 :structure="$structure ?? null" :pays="$pays ?? null" />
        <!-- Étape 2 -->

        <!-- Étape 3 -->
            <x-forms.structures.step3 :structure="$structure ?? null" />
        <!-- Étape 3 -->

        <!-- Étape 4 -->
            <x-forms.structures.step4 :structure="$structure ?? null"  />

        <!-- Étape 4 -->

        <!-- Étape 5 -->
            <x-forms.structures.step5 :structure="$structure ?? null"/>
        <!-- Étape 5 -->
        <div class="d-flex justify-content-between mt-4">
            <button type="button" id="prevBtn" class="btn btn-secondary" onclick="changeStep(-1)">⬅️ Précédent</button>
            <button type="button" id="nextBtn" class="btn btn-primary" onclick="changeStep(1)">Suivant ➡️</button>
        </div>
        <div class="mb-8"></div>
    </form>
    {{-- Fin formulaire --}}
     </fieldset>
</div>
@stop

@push('css')

<style>

.step-indicator {
  display: flex;
  justify-content: space-between;
  margin-bottom: 2.5rem;
  font-family: 'Poppins', sans-serif;
  user-select: none;
  position: relative;
}

.step {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  color: #6c757d;
  cursor: pointer;
  position: relative;
  transition: color 0.3s ease;
}

/* Barre entre les étapes */
.step:not(:last-child)::after {
  content: "";
  position: absolute;
  top: 22px; /* centré verticalement par rapport au cercle */
  right: 0;
  width: 100%;
  height: 4px;
  background-color: #dee2e6;
  z-index: -1;
  transform: translateX(50%);
  border-radius: 2px;
  transition: background-color 0.3s ease;
}

/* Cercle contenant le numéro ou la coche */
.step-icon {
  width: 40px;
  height: 40px;
  border: 3px solid #6c757d;
  border-radius: 50%;
  background-color: white;
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 8px;
  font-weight: 700;
  font-size: 1.2rem;
  transition: all 0.3s ease;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  position: relative;
}

/* Texte label */
.step-label {
  font-size: 1rem;
  text-align: center;
  white-space: nowrap;
}

/* État actif */
.step.active {
  color: #0d6efd;
}

.step.active .step-icon {
  border-color: #0d6efd;
  box-shadow: 0 0 10px rgba(13, 110, 253, 0.5);
}

/* État complété */
.step.completed {
  color: #198754; /* vert Bootstrap */
}

.step.completed .step-icon {
  border-color: #198754;
  background-color: #198754;
  color: white;
  box-shadow: 0 0 10px rgba(25, 135, 84, 0.5);
}

/* SVG coche */
.step.completed .step-icon .step-number {
  display: none;
}

.step.completed .step-icon::before {
  content: '';
  position: absolute;
  width: 20px;
  height: 14px;
  border-left: 4px solid white;
  border-bottom: 4px solid white;
  transform: rotate(-45deg);
  left: 10px;
  top: 9px;
}

/* Barre entre les étapes complétées */
.step.completed:not(:last-child)::after {
  background-color: #198754;
}

/* Hover pour étapes non-actives */
.step:not(.active):not(.completed):hover {
  color: #0d6efd;
}

.step:not(.active):not(.completed):hover .step-icon {
  border-color: #0d6efd;
  box-shadow: 0 0 8px rgba(13, 110, 253, 0.3);
}

/* ------ */

.domaine-tag {
  display: inline-flex;
  align-items: center;
  background-color: #007bff;
  color: white;
  border-radius: 5px;
  padding: 0.5rem 1rem;
  margin-right: 0.5rem;
  margin-bottom: 0.5rem;
  font-size: 0.875rem;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.domaine-tag .btn-close {
  margin-left: 0.75rem;
  filter: invert(1); /* Rend le X blanc */
}

.step-indicator {
    display: flex;
    justify-content: space-between;
    margin-bottom: 2rem;
}
.step {
    flex: 1;
    text-align: center;
    padding: 10px;
    border-bottom: 3px solid lightgray;
    font-weight: bold;
    color: gray;
}
.step.active {
    border-color: #0d6efd;
    color: #0d6efd;
}
.form-step {
    display: none;
}
.form-step.active {
    display: block;
}

</style>

@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
document.addEventListener('DOMContentLoaded', () => {
  const steps = document.querySelectorAll('.step');
  let currentStep = 0; // index étape courante (0-based)

  function updateSteps() {
    steps.forEach((step, index) => {
      step.classList.remove('active', 'completed');

      if (index < currentStep) {
        step.classList.add('completed');
      } else if (index === currentStep) {
        step.classList.add('active');
      }
    });
  }

  // Fonction publique pour changer étape
  window.setCurrentStep = (stepIndex) => {
    if (stepIndex >= 0 && stepIndex < steps.length) {
      currentStep = stepIndex;
      updateSteps();
    }
  };

  updateSteps();

  // Si tu veux, tu peux aussi écouter un événement sur les clics pour changer l’étape
  steps.forEach((step, index) => {
    step.addEventListener('click', () => {
      window.setCurrentStep(index);
    });
  });

  // Exemple : pour connecter avec ton formulaire multistep existant
  window.changeStep = function(n) {
    const newStep = currentStep + n;
    if (newStep < 0 || newStep >= steps.length) {
      if(newStep === steps.length){
        document.getElementById("multiStepForm").submit();
      }
      return;
    }
    currentStep = newStep;
    updateSteps();
    showStep(currentStep); // ta fonction existante pour afficher la bonne étape du formulaire
  };
});

</script>



<script>
    document.addEventListener('DOMContentLoaded', function () {
        const siteWebInput = document.getElementById('site_web');
        siteWebInput.addEventListener('blur', function () {
            let val = siteWebInput.value.trim();
            if (val && !val.startsWith('http://') && !val.startsWith('https://')) {
                siteWebInput.value = 'https://' + val;
            }
        });
    });
</script>

<script>
let currentStep = 0;
const steps = document.querySelectorAll('.form-step');
const indicators = document.querySelectorAll('.step');

function showStep(index) {
    steps.forEach((step, i) => {
        step.classList.toggle('active', i === index);
        indicators[i].classList.toggle('active', i === index);
    });

    document.getElementById("prevBtn").style.display = index === 0 ? "none" : "inline-block";
    document.getElementById("nextBtn").innerText = index === steps.length - 1 ? "✅ Soumettre" : "Suivant ➡️";
}

function changeStep(n) {
    if (n === 1 && !validateStep()) return;
    currentStep += n;
    if (currentStep >= steps.length) {
        document.getElementById("multiStepForm").submit();
        return;
    }
    showStep(currentStep);
}

function validateStep() {
    const inputs = steps[currentStep].querySelectorAll("input, textarea");
    for (let input of inputs) {
        if (input.hasAttribute("required") && !input.value) {
            input.classList.add("is-invalid");
            return false;
        } else {
            input.classList.remove("is-invalid");
        }
    }
    return true;
}

showStep(currentStep);
</script>

<script>
    // JS gestion des domaines d'interventions
    document.addEventListener('DOMContentLoaded', () => {
        const domainesSelect = document.getElementById('domaine-select');
        const addButton = document.getElementById('add-domaine');
        const container = document.getElementById('domaines-container');
        const hiddenInputs = document.getElementById('domaines-hidden-inputs');

        const domainesAjoutes = new Set();

        addButton.addEventListener('click', () => {
            const selectedValue = domainesSelect.value;
            const selectedText = domainesSelect.options[domainesSelect.selectedIndex].text;

            // 🟡 Si rien n'est sélectionné
            if (selectedValue === '' ) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Aucun domaine sélectionné',
                    text: 'Veuillez choisir un domaine avant d’ajouter.',
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true
                });
                return;
            }

            // 🔁 Si déjà sélectionné
            if (domainesAjoutes.has(selectedValue)) {
                Swal.fire({
                    icon: 'info',
                    title: 'Domaine déjà ajouté',
                    text: `"${selectedText}" est déjà dans la liste.`,
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true
                });
                return;
            }

            domainesAjoutes.add(selectedValue);

            // 🟡 Création du badge visuel
            const tag = document.createElement('div');
            tag.className = 'badge bg-warning text-dark d-flex align-items-center px-3 py-2';
            tag.style.margin = '5px';
            tag.style.borderRadius = '12px';
            tag.style.fontSize = '1rem';
            tag.style.fontWeight = '500';
            tag.setAttribute('data-nom', selectedValue);

            tag.innerHTML = `
                <span>${selectedText}</span>
                <button 
                    type="button" 
                    class="ms-2 text-danger fw-bold border-0 bg-transparent remove-tag" 
                    style="cursor: pointer; font-size: 1.3rem;" 
                    data-nom="${selectedValue}">
                    &times;
                </button>
            `;
            container.appendChild(tag);

            // 🟡 Création de l’input caché
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'domaines[]';
            hidden.value = selectedValue;
            hidden.setAttribute('data-nom', selectedValue);
            hidden.id = `domaine-hidden-${selectedValue.replace(/\s+/g, '-').replace(/[^\w\-]/g, '')}`;
            hiddenInputs.appendChild(hidden);

            // 🔴 Gestion de suppression
            tag.querySelector('.remove-tag').addEventListener('click', () => {
                domainesAjoutes.delete(selectedValue);
                tag.remove();
                const inputToRemove = hiddenInputs.querySelector(`input[data-nom="${selectedValue}"]`);
                if (inputToRemove) inputToRemove.remove();
            });
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let projetIndex = {{ count(old('projets', $structure->projets ?? [])) }};

    const container = document.getElementById('projets-container');
    const addProjetBtn = document.getElementById('add-projet');

    // Fonction pour créer un nouveau bloc projet
    function createProjetBloc(index) {
        const bloc = document.createElement('div');
        bloc.className = 'projet-bloc border p-3 mb-3 rounded shadow-sm';

        bloc.innerHTML = `
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Type de projet</label>
                    <select name="projets[${index}][type]" class="form-control" required>
                        <option value="" disabled selected>-- Choisir un type --</option>
                        <option value="Realise">Réalisé</option>
                        <option value="En cours">En cours</option>
                        <option value="A venir">À venir</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Titre du projet</label>
                    <input type="text" name="projets[${index}][titre]" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="projets[${index}][description]" class="form-control" rows="2"></textarea>
            </div>

            <div class="form-group mb-3">
                <label for="projets_rapport_${index}">Rapport PDF (optionnel)</label>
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

            <button type="button" class="btn btn-danger btn-sm remove-projet">
                ❌ Retirer ce projet
            </button>
        `;

        // Attacher l’événement de suppression
        bloc.querySelector('.remove-projet').addEventListener('click', () => bloc.remove());

        // Attacher l’événement pour mettre à jour le nom du fichier
        const fileInput = bloc.querySelector('.custom-file-input');
        const fileLabel = bloc.querySelector('.custom-file-label');
        fileInput.addEventListener('change', function () {
            const fileName = this.files[0]?.name || "Choisir un fichier";
            fileLabel.innerText = fileName;
        });

        return bloc;
    }

    // Ajout d’un nouveau projet
    addProjetBtn.addEventListener('click', () => {
        const newBloc = createProjetBloc(projetIndex);
        container.appendChild(newBloc);
        projetIndex++;
    });

    // Réactivation des boutons "Retirer" pour les blocs existants
    container.querySelectorAll('.remove-projet').forEach(button => {
        button.addEventListener('click', function () {
            this.closest('.projet-bloc').remove();
        });
    });

    // Mise à jour du label pour les champs déjà présents
    document.querySelectorAll('.custom-file-input').forEach(input => {
        input.addEventListener('change', function () {
            const fileName = this.files[0]?.name || "Choisir un fichier";
            this.nextElementSibling.innerText = fileName;
        });
    });
});
</script>



@endpush
