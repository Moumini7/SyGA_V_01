<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Structure;

class StatRechStructures extends Component
{
    use WithPagination;

    public $nom_structure, $type_demande, $categorie_juridique, $profil_cible, $pays, $region, $province, $zone_intervention, $partenaires, $domaine_intervention;

    protected $paginationTheme = 'bootstrap'; // Si tu utilises Bootstrap

    public function updating($property)
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Structure::query();

        if ($this->nom_structure) $query->where('nom_structure', 'like', "%{$this->nom_structure}%");
        if ($this->type_demande) $query->where('type_demande', $this->type_demande);
        if ($this->categorie_juridique) $query->where('categorie_juridique', $this->categorie_juridique);
        if ($this->profil_cible) $query->where('profil_cible', $this->profil_cible);
        if ($this->pays) $query->where('pays', $this->pays);
        if ($this->region) $query->where('region', $this->region);
        if ($this->province) $query->where('province', $this->province);
        if ($this->zone_intervention) $query->where('zone_intervention', 'like', "%{$this->zone_intervention}%");
        if ($this->partenaires) $query->where('partenaires', 'like', "%{$this->partenaires}%");

        if ($this->domaine_intervention) {
            $query->whereHas('domaines', function ($q) {
                $q->where('nom_domaine', 'like', "%{$this->domaine_intervention}%");
            });
        }

        $structures = $query->latest()->paginate(10);

        return view('livewire.stat-rech-structures', compact('structures'));
    }
}