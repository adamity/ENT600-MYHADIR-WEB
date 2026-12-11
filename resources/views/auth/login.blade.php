<x-layouts.base title="Log in" class="flex flex-col">
    <div class="flex justify-end p-3">
        <x-theme-picker />
    </div>

    <main class="grid flex-1 place-items-center px-4 pb-16">
        <div class="w-full max-w-sm">
            <div class="text-center">
                @if ($logo)
                    <img src="{{ $logo }}" alt="{{ $school }} logo" class="mx-auto mb-4 size-16 object-contain rounded-lg">
                @endif
                <h1 class="text-2xl font-semibold tracking-tight">MyHadir</h1>
                <p class="text-base-content/60">{{ $school }}</p>
            </div>

            <x-panel as="form" method="POST" action="{{ route('login') }}" class="mt-6">
                @csrf
                <div class="px-4 pt-2 pb-4">
                    <x-field label="Email" name="email">
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="input w-full">
                    </x-field>
                    <x-field label="Password" name="password">
                        <input type="password" name="password" required autocomplete="current-password" class="input w-full">
                    </x-field>
                    <label class="label mt-3 gap-2 text-base-content">
                        <input type="checkbox" name="remember" class="checkbox checkbox-sm">
                        Remember me
                    </label>
                </div>
                <x-slot:footer>
                    <button class="btn btn-primary w-full">Log in</button>
                </x-slot:footer>
            </x-panel>

            <p class="mt-4 text-sm text-base-content/60">Parents use the MyHadir app. This site is for teachers and the school office.</p>
        </div>
    </main>
</x-layouts.base>
