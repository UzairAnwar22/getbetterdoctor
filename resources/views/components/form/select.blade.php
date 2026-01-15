<div class="mb-3">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if ($required)
            <sup class="text-red-800">*</sup>
        @endif
    </label>
    <select name="{{ $name }}" id="{{ $name }}"
        class="form-select-field" {{ $attributes }}>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @if ($options)
            @foreach ($options as $option)
                <option value="{{ $option['id'] }}" @if(isset($option['selected']) && $option['selected']) selected @endif>{{ $option['text'] }}</option>
            @endforeach
        @else
            {{ $slot }}
        @endif
    </select>
    @isset($hint)
        <span class="text-xs text-gray-400">{{ $hint }}</span>
    @endisset
</div>
