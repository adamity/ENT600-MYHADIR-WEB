@props(['href', 'active' => false])

<li><a href="{{ $href }}" @class(['menu-active' => $active])>{{ $slot }}</a></li>
