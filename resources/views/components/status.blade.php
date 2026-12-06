@props(['status'])

@php
    $badges = [
        'present' => ['badge-success', 'Present'],
        'late' => ['badge-warning', 'Late'],
        'absent' => ['badge-error', 'Absent'],
        'not_yet' => ['badge-ghost', 'Not yet'],
    ];
@endphp

@if (isset($badges[$status]))
    <span class="badge whitespace-nowrap {{ $badges[$status][0] }}">{{ $badges[$status][1] }}</span>
@else
    <span class="whitespace-nowrap text-base-content/50">No school</span>
@endif
