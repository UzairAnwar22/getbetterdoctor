@props(['type', 'provider', 'data'])
@foreach($data as $menu)
    <x-menu.item label="{{
        ucwords(str_replace('_', ' ', $menu))
    }}" :link="route('webhooks.index', [
        'provider' => $provider,
        'menu' => $menu
    ])" icon="ri-briefcase-3-line'"/>
@endforeach
