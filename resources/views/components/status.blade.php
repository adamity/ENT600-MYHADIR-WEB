@props(['status', 'count' => null])

@php
    $labels = ['present' => 'Present', 'late' => 'Late', 'absent' => 'Absent', 'not_yet' => 'Not yet'];
    $colors = ['present' => 'bg-success', 'late' => 'bg-warning', 'absent' => 'bg-error', 'not_yet' => 'bg-base-content/20'];
@endphp

@if (isset($labels[$status]))
    <span class="inline-flex items-center gap-2 whitespace-nowrap">
        <span class="size-2.5 shrink-0 rounded-xs {{ $colors[$status] }}"></span>
        {{ $labels[$status] }}
        @isset($count)
            <span class="font-semibold tabular-nums">{{ $count }}</span>
        @endisset
    </span>
@else
    <span class="whitespace-nowrap text-base-content/60">No school</span>
@endif
