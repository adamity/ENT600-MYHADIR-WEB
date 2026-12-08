@props(['pupils', 'large' => false])

{{-- The register at a glance: one square per pupil, in the order present, late, absent, not yet. --}}
@php
    $order = ['present' => 0, 'late' => 1, 'absent' => 2];
    $colors = ['present' => 'bg-success', 'late' => 'bg-warning', 'absent' => 'bg-error'];
@endphp

<div {{ $attributes->class(['flex flex-wrap', $large ? 'gap-1.5' : 'gap-1']) }} aria-hidden="true">
    @foreach ($pupils->sortBy(fn(array $row) => $order[$row['status']] ?? 3) as $row)
        <span title="{{ $row['student']->name }}" @class([
            'rounded-xs',
            $large ? 'size-4' : 'size-2.5',
            $colors[$row['status']] ?? 'bg-base-content/15',
        ])></span>
    @endforeach
</div>
