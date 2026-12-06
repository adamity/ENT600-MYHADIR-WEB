<x-layouts.base title="Log in" class="grid place-items-center p-4">
    <div class="absolute top-2 right-2">
        <x-theme-picker />
    </div>

    <div class="card w-full max-w-sm bg-base-100 shadow-sm">
        <form method="POST" action="{{ route('login') }}" class="card-body">
            @csrf
            <h1 class="card-title text-2xl">MyHadir</h1>
            <p class="text-base-content/70">{{ $school }}</p>

            <x-field label="Email" name="email">
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="input w-full">
            </x-field>
            <x-field label="Password" name="password">
                <input type="password" name="password" required class="input w-full">
            </x-field>
            <label class="label mt-2">
                <input type="checkbox" name="remember" class="checkbox checkbox-sm">
                Remember me
            </label>

            <button class="btn btn-primary mt-4">Log in</button>
        </form>
    </div>
</x-layouts.base>
