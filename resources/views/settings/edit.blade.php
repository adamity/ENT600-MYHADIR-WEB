<x-layouts.app title="Settings">
    <form method="POST" action="{{ route('settings.update') }}" class="card max-w-xl bg-base-100 shadow-sm">
        @csrf
        @method('PUT')

        <div class="card-body">
            <x-field label="School name" name="school_name">
                <input type="text" name="school_name" value="{{ old('school_name', $settings['school_name'] ?? '') }}" required maxlength="255" class="input w-full">
            </x-field>
            <x-field label="State" name="state" hint="Sets the school week and public holidays. Changing it keeps your own calendar edits.">
                <select name="state" class="select w-full">
                    @foreach (App\Enums\State::cases() as $state)
                        <option value="{{ $state->value }}" @selected(old('state', $settings['state'] ?? '') === $state->value)>{{ $state->value }}</option>
                    @endforeach
                </select>
            </x-field>
            <x-field label="Current school year" name="current_year" hint="Classes and enrolments of this year are the active ones. Change it when the new year starts.">
                <input type="number" name="current_year" value="{{ old('current_year', $settings['current_year'] ?? '') }}" required min="2000" max="2100" class="input w-full">
            </x-field>
            <x-field label="Late after" name="late_cutoff" hint="Scans after this time are saved as Late. Changing it does not change past records.">
                <input type="time" name="late_cutoff" value="{{ old('late_cutoff', $settings['late_cutoff'] ?? '') }}" required class="input w-full">
            </x-field>

            <div class="card-actions mt-4 justify-end">
                <button class="btn btn-primary">Save</button>
            </div>
        </div>
    </form>
</x-layouts.app>
