@props(['href', 'active' => false])

<li><a href="{{ $href }}" @if ($active) aria-current="page" @endif>{{ $slot }}</a></li>
