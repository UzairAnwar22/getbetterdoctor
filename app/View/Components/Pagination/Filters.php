<?php

namespace App\View\Components\Pagination;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Filters extends Component
{

    public $filters;
    public $totalRecords;

    /**
     * Create a new component instance.
     */
    public function __construct($filters, $totalRecords)
    {
        $this->filters = $filters;
        $this->totalRecords = $totalRecords;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.pagination.filters');
    }
}
