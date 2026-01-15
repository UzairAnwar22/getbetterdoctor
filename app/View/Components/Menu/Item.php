<?php

namespace App\View\Components\Menu;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Item extends Component
{

    public $label;
    public $link;
    public $icon;
    /**
     * Create a new component instance.
     */
    public function __construct($label, $link = '', $icon = '')
    {
        $this->label = $label;
        $this->link = $link;
        $this->icon = $icon;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.menu.item');
    }
}
