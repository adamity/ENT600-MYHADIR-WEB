@props(['title' => null, 'description' => null, 'as' => 'section'])

<{{ $as }} {{ $attributes->class('card border border-base-content/10 bg-base-100') }}>
    @if ($title || isset($actions))
        <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 border-b border-base-content/10 px-4 py-3">
            <div class="min-w-0">
                @if ($title)
                    <h2 class="font-semibold">{{ $title }}</h2>
                @endif
                @if ($description)
                    <p class="text-sm text-base-content/60">{{ $description }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    {{ $slot }}

    @isset($footer)
        <div class="flex flex-wrap items-center justify-end gap-2 border-t border-base-content/10 px-4 py-3">{{ $footer }}</div>
    @endisset
</{{ $as }}>
