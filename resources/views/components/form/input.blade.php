@props(['parentClass'])
<div class="{{ $parentClass ?? 'mb-3' }}">
    @if ($type == 'radio')
        <div class="flex items-start">
            <div class="radio-container">
                <div>
                    <input id="{{ str_slug($label) }}" name="{{ $name }}" type="radio" value="{{ $value }}" {{ $attributes->merge([
                        'class' => 'radio-input'
                    ]) }}>
                    <label for="{{ str_slug($label) }}" class="radio-label">{{ $label }}</label>
                </div>
                @if (isset($placeholder) && !empty($placeholder))
                    <p class="hint-placeholder">{{ $placeholder }}</p>
                @endif
            </div>
        </div>
    @elseif($type == 'checkbox')
        <div class="flex items-start">
            <div class="checkbox-container">
                <div>
                    <input id="{{ str_slug($label) }}" name="{{ $name }}" type="checkbox" value="{{ $value }}" {{ $attributes->merge([
                        'class' => 'checkbox-input'
                    ]) }}>
                    <label for="{{ str_slug($label) }}" class="checkbox-label">{{ $label }}</label>
                </div>
                @if (isset($placeholder) && !empty($placeholder))
                    <p class="hint-placeholder">{{ $placeholder }}</p>
                @endif
            </div>
        </div>
    @else
        @if(!empty($label))
        <label for="{{ str_slug($label) }}" class="form-label">
            {{ $label }}
            @if ($attributes->has('required'))
                <sup class="text-red-800">
                    *
                </sup>
            @endif
        </label>
        @endif
        <input type="{{ $type }}" name="{{ $name }}" id="@if(!empty($label)){{ str_slug($label) }}@else{{ str_slug($name) }}@endif"
            value="{{ $value }}" placeholder="{{ $placeholder }}" {{ $attributes->merge([
                'class' => 'form-field'
            ]) }} autocomplete="off">
    @endif
    @isset($hint)
        <span class="text-xs text-gray-400">{{ $hint }}</span>
    @endisset
</div>
