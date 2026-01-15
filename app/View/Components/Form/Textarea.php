<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Textarea extends Component
{
    public $label;
    public $name;
    public $placeholder;
    public $attributes;
    public $hint;

    /**
     * Create a new component instance.
     */
    public function __construct($label, $name = '', $placeholder = '', $attributes = [], $hint = '')
    {
        $this->label = $label;
        $this->name = $name;
        $this->placeholder = $placeholder;
        $this->attributes = $attributes;
        $this->hint = $hint;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.textarea');
    }
}
