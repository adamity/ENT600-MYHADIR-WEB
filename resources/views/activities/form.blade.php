<x-layouts.app :title="$activity->exists ? 'Edit ' . $activity->title : 'New activity'">
    <form method="POST" action="{{ $activity->exists ? route('activities.update', $activity) : route('activities.store') }}" class="card max-w-xl bg-base-100 shadow-sm">
        @csrf
        @if ($activity->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            <x-field label="Title" name="title">
                <input type="text" name="title" value="{{ old('title', $activity->title) }}" required placeholder="Pertandingan Pidato" class="input w-full">
            </x-field>
            <div class="grid grid-cols-2 gap-3">
                <x-field label="Level" name="level">
                    <select name="level" class="select w-full">
                        @foreach (['school' => 'School', 'district' => 'District', 'state' => 'State', 'national' => 'National'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('level', $activity->level?->value) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field label="Date" name="held_on">
                    <input type="date" name="held_on" value="{{ old('held_on', $activity->held_on) }}" required class="input w-full">
                </x-field>
            </div>

            <div class="card-actions mt-4 justify-end">
                <a href="{{ $activity->exists ? route('activities.show', $activity) : route('activities.index') }}" class="btn btn-ghost">Cancel</a>
                <button class="btn btn-primary">Save</button>
            </div>
        </div>
    </form>
</x-layouts.app>
