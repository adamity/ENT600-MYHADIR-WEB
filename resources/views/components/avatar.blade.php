@props(['name'])

@php
    // Identicon: the name's hash picks a 5 by 5 pattern, mirrored left to right, and one of the theme's colours.
    $hash = md5(Str::lower(trim($name)));
    $path = '';

    foreach (range(0, 14) as $i) {
        if (hexdec($hash[$i]) % 2 === 0) {
            [$x, $y] = [intdiv($i, 5), $i % 5];
            $path .= "M{$x} {$y}h1v1h-1z";

            if ($x < 2) {
                $path .= 'M' . (4 - $x) . " {$y}h1v1h-1z";
            }
        }
    }

    $colour = ['text-primary', 'text-secondary', 'text-accent', 'text-info', 'text-success', 'text-error'][hexdec($hash[15]) % 6];
@endphp

<svg viewBox="-1 -1 7 7" aria-hidden="true" {{ $attributes->class(['shrink-0 rounded-field bg-base-200', $colour]) }}>
    <path fill="currentColor" d="{{ $path }}" />
</svg>
