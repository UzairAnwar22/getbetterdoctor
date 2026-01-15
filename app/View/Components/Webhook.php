<?php

namespace App\View\Components;

use App\Models\Webhook as ModelsWebhook;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Webhook extends Component
{
    public $provider;
    public $data;

    /**
     * Create a new component instance.
     */
    public function __construct($provider)
    {
        $this->provider = strtolower($provider);

        $this->data = ModelsWebhook::select('name', 'metadata')
            ->where('provider', $provider)
            ->groupBy('name')
            ->get()
            ->pluck('name');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.webhook', [
            'provider' => $this->provider,
            'data' => $this->data
        ]);
    }
}
