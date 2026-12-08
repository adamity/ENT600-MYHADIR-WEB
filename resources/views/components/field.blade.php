@props(['label', 'name' => null, 'hint' => null])

<fieldset {{ $attributes->class('fieldset') }}>
    <legend class="fieldset-legend">{{ $label }}</legend>
    {{ $slot }}
    @if ($name && $errors->has($name))
        <p class="label whitespace-normal text-error">{{ $errors->first($name) }}</p>
    @elseif ($hint)
        <p class="label whitespace-normal">{{ $hint }}</p>
    @endif
</fieldset>
