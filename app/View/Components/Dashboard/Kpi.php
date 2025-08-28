<?php

namespace App\View\Components\Dashboard;

use Illuminate\View\Component;

class Kpi extends Component
{
    public $value;
    public $title;
    public $icon;
    public $bgColor;

    public function __construct($value, $title, $icon = '📊', $bgColor = 'bg-white')
    {
        $this->value = $value;
        $this->title = $title;
        $this->icon = $icon;
        $this->bgColor = $bgColor;
    }

    public function render()
    {
        return view('components.dashboard.kpi');
    }
}