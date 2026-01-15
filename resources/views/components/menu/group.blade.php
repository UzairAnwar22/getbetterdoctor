@props(['label', 'icon'])
@php
    $id = preg_replace('/[^a-zA-Z0-9]/', '', $label);
@endphp
<li class="nav-item">
    <a class="nav-link menu-link" href="#{{$id}}SidebarMenu" data-bs-toggle="collapse" role="button"
        aria-expanded="false" aria-controls="{{$id}}SidebarMenu">
        @if(isset($icon) && !empty($icon))
            <i class="{{$icon}}"></i>
        @endif
        <span class="text-gray-700 font-medium">{{$label}}</span>
    </a>
    <div class="collapse menu-dropdown" id="{{$id}}SidebarMenu">
        <ul class="nav nav-sm flex-column">
            <!-- Slot content -->
            {{$slot}}
        </ul>
    </div>
</li>
