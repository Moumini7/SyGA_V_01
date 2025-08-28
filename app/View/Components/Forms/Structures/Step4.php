<?php

namespace App\View\Components\Forms\Structures;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Domaine;

class Step4 extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $domaines = Domaine::all();
        //dd($domaines);
        return view('components.forms.structures.step4', compact('domaines'));
    }
}
