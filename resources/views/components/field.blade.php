@props(['label', 'name' => null, 'hint' => null])

<fieldset {{ $attributes->class('fieldset') }}>
    <legend class="fieldset-legend">{{ $label }}</legend>
    {{ $slot }}
    @if ($name && $errors->has($name))
        <p class="label text-error">{{ $errors->first($name) }}</p>
    @elseif ($hint)
        <p class="label">{{ $hint }}</p>
    @endif
</fieldset>
