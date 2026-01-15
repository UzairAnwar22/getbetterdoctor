@props(['label', 'link', 'icon'])

@php
    $isActive = request()->url() === $link; // Check if the current URL matches the link
@endphp

<li class="nav-item">
    <a class="nav-link menu-link {{ $isActive ? 'active' : '' }}" href="{{ $link }}">
        @if(isset($icon) && !empty($icon))
            <i class="{{ $icon }}"></i>
        @endif
        <span class="{{ $isActive ? 'text-primary-700' : 'text-gray-700' }} font-medium">{{ $label }}</span>
    </a>
</li>
