@php
    $themes = [
        'light', 'dark', 'cupcake', 'bumblebee', 'emerald', 'corporate', 'synthwave', 'retro', 'cyberpunk',
        'valentine', 'halloween', 'garden', 'forest', 'aqua', 'lofi', 'pastel', 'fantasy', 'wireframe', 'black',
        'luxury', 'dracula', 'cmyk', 'autumn', 'business', 'acid', 'lemonade', 'night', 'coffee', 'winter', 'dim',
        'nord', 'sunset', 'caramellatte', 'abyss', 'silk',
    ];
@endphp

<details class="dropdown dropdown-end">
    <summary class="btn btn-ghost">Theme: <span data-theme-name class="font-normal">light</span></summary>
    <ul class="dropdown-content menu z-30 max-h-[70vh] w-60 flex-nowrap overflow-y-auto rounded-box bg-base-200 p-2 shadow-lg">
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
