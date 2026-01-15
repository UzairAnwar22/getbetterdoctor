<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Input extends Component
{
    public $label;
    public $type;
    public $name;
    public $placeholder;
    public $value;
    public $attributes;
    public $hint;

    /**
     * Create a new component instance.
     */
    public function __construct($label, $type = 'text', $name = '', $placeholder = '', $value = '', $attributes = [], $hint = '')
    {
        $this->label = $label;
        $this->type = $type;
        $this->name = $name;
        $this->placeholder = $placeholder;
        $this->value = $value;
        $this->attributes = $attributes;
        $this->hint = $hint;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.input');
    }
}
