<div class="mb-3">
    <label for="{{ str_slug($label) }}" class="form-label">
        {{ $label }}
        @if ($attributes->has('required'))
            <sup class="text-red-800">
                *
            </sup>
        @endif
    </label>
    <textarea name="{{ $name }}" id="{{ str_slug($label) }}" placeholder="{{ $placeholder }}"
    class="form-field" {{ $attributes }}>@isset($slot){{ $slot }}@endisset</textarea>
    @isset($hint)
        <span class="text-xs text-gray-400">{{ $hint }}</span>
    @endisset
</div>
