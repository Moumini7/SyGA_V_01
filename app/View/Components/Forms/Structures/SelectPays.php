<?php

namespace App\View\Components\Forms\Structures;

use Illuminate\View\Component;

class SelectPays extends Component
{
    public $pays;
    public $structure;

    /**
     * Create a new component instance.
     */
    public function __construct($pays, $structure = null)
    {
        $this->pays = $pays;
        $this->structure = $structure;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.forms.structures.select-pays');
    }
}