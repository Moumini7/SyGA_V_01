<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Structure;

class Compteur extends Component
{
    public $count = 1;
    public function increment()
    {
        $this->count++;
    }
    public function decrement()
    {
        $this->count--;
    }

    public function render()
    {
        $structures = Structure::with(['projets_structure', 'domaines_structure'])->latest()->get(); 
        return view('livewire.compteur', compact('structures'));
    }
}