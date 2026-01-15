<form action="{{ $action }}" method="{{ strtoupper($method) }}" {{ $attributes->merge(['class' => '']) }}>
    @if (strtoupper($method) === 'POST')
        @csrf
    @endif
    {{ $slot }}
</form>
