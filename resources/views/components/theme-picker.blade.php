@props(['up' => false])

@php
    $themes = [
        'light', 'dark', 'cupcake', 'bumblebee', 'emerald', 'corporate', 'synthwave', 'retro', 'cyberpunk',
        'valentine', 'halloween', 'garden', 'forest', 'aqua', 'lofi', 'pastel', 'fantasy', 'wireframe', 'black',
        'luxury', 'dracula', 'cmyk', 'autumn', 'business', 'acid', 'lemonade', 'night', 'coffee', 'winter', 'dim',
        'nord', 'sunset', 'caramellatte', 'abyss', 'silk',
    ];
@endphp

<details @class(['dropdown', 'dropdown-top block' => $up, 'dropdown-end' => ! $up])>
    <summary @class(['btn btn-ghost btn-sm font-normal', 'w-full justify-between' => $up])>
        Theme <span data-theme-name class="text-base-content/60">light</span>
    </summary>
    <ul @class([
        'dropdown-content menu z-30 max-h-[60vh] w-60 flex-nowrap overflow-y-auto rounded-box border border-base-content/10 bg-base-100 p-2 shadow-lg',
        'mb-1' => $up,
        'mt-1' => ! $up,
    ])>
        @foreach ($themes as $theme)
            <li>
                <button type="button" data-set-theme="{{ $theme }}" class="justify-between">
                    {{ $theme }}
                    <span data-theme="{{ $theme }}" class="flex gap-1 rounded-field bg-base-100 p-1">
                        <span class="size-2 rounded-full bg-primary"></span>
                        <span class="size-2 rounded-full bg-secondary"></span>
                        <span class="size-2 rounded-full bg-accent"></span>
                        <span class="size-2 rounded-full bg-neutral"></span>
                    </span>
                </button>
            </li>
        @endforeach
    </ul>
</details>
