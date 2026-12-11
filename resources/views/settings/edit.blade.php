<x-layouts.app title="Settings">
    <x-slot:description>School-wide values used by the web and the app.</x-slot:description>

    <x-panel as="form" method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="max-w-2xl">
        @csrf
        @method('PUT')

        <div class="px-4 pt-2 pb-4">
            <x-field label="School name" name="school_name">
                <input type="text" name="school_name" value="{{ old('school_name', $settings['school_name'] ?? '') }}" required maxlength="255" class="input w-full">
            </x-field>
            <x-field label="School logo" name="logo" hint="PNG, JPG or WebP, up to 1 MB. A square logo looks best. It shows in the menu, on the log in page, on QR cards and in the browser tab.">
                <div class="flex items-center gap-4">
                    @if ($logo)
                        <img src="{{ $logo }}" alt="Current logo" class="size-14 shrink-0 rounded-field border border-base-content/10 bg-base-100 object-contain p-1">
                    @endif
                    <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" class="file-input w-full">
                </div>
                @if ($logo)
                    <label class="label mt-1 gap-2 text-base-content">
                        <input type="checkbox" name="remove_logo" value="1" class="checkbox checkbox-sm">
                        Remove the logo
                    </label>
                @endif
            </x-field>
            <x-field label="State" name="state" hint="Sets the school week and public holidays. Changing it keeps your own calendar edits.">
                <select name="state" class="select w-full">
                    @foreach (App\Enums\State::cases() as $state)
                        <option value="{{ $state->value }}" @selected(old('state', $settings['state'] ?? '') === $state->value)>{{ $state->value }}</option>
                    @endforeach
                </select>
            </x-field>
            <div class="grid gap-x-4 sm:grid-cols-2">
                <x-field label="Current school year" name="current_year" hint="Classes of this year are the active ones. Change it when the new year starts.">
                    <input type="number" name="current_year" value="{{ old('current_year', $settings['current_year'] ?? '') }}" required min="2000" max="2100" class="input w-full">
                </x-field>
                <x-field label="Late after" name="late_cutoff" hint="Scans after this time are saved as Late. Past records stay as they are.">
                    <input type="time" name="late_cutoff" value="{{ old('late_cutoff', $settings['late_cutoff'] ?? '') }}" required class="input w-full">
                </x-field>
            </div>
        </div>

        <x-slot:footer>
            <button class="btn btn-primary">Save settings</button>
        </x-slot:footer>
    </x-panel>
</x-layouts.app>
