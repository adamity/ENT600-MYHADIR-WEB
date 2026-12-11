@props(['up' => false])

@php
    $themes = [
        'light', 'dark', 'cupcake', 'bumblebee', 'emerald', 'corporate', 'synthwave', 'retro', 'cyberpunk',
        'valentine', 'halloween', 'garden', 'forest', 'aqua', 'lofi', 'pastel', 'fantasy', 'wireframe', 'black',
        'luxury', 'dracula', 'cmyk', 'autumn', 'business', 'acid', 'lemonade', 'night', 'coffee', 'winter', 'dim',
        'nord', 'sunset', 'caramellatte', 'abyss', 'silk',
    ];
@endphp

<details @class(['dropdown', 'dropdown-top' => $up, 'dropdown-end' => ! $up])>
    <summary class="btn btn-square btn-ghost btn-sm" aria-label="Theme" title="Theme">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 0 0 3.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008Z" />
        </svg>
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
