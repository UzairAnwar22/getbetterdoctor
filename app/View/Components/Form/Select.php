<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Select extends Component
{
    public $name;
    public $label;
    public $placeholder;
    public $required;
    public $options;
    public $hint;

    /**
     * Create a new component instance.
     *
     * @param string $name
     * @param string $label
     * @param string|null $placeholder
     * @param bool $required
     * @param array|null $options
     */
    public function __construct($name, $label, $placeholder = null, $required = false, $options = null, $hint = '')
    {
        $this->name = $name;
        $this->label = $label;
        $this->placeholder = $placeholder;
        $this->required = $required;
        $this->options = $options;
        $this->hint = $hint;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.select');
    }
}
