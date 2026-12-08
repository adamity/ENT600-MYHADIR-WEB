<x-layouts.app :title="$activity->exists ? 'Edit activity' : 'New activity'"
    :crumbs="$activity->exists ? ['Activities' => route('activities.index'), $activity->title => route('activities.show', $activity)] : ['Activities' => route('activities.index')]">
    @unless ($activity->exists)
        <x-slot:description>Add the pupils who took part after you save.</x-slot:description>
    @endunless

    <x-panel as="form" method="POST" action="{{ $activity->exists ? route('activities.update', $activity) : route('activities.store') }}" class="max-w-2xl">
        @csrf
        @if ($activity->exists)
            @method('PUT')
        @endif

        <div class="px-4 pt-2 pb-4">
            <x-field label="Title" name="title">
                <input type="text" name="title" value="{{ old('title', $activity->title) }}" required placeholder="Pertandingan Pidato" class="input w-full">
            </x-field>
            <div class="grid gap-x-4 sm:grid-cols-2">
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
        </div>

        <x-slot:footer>
            <a href="{{ $activity->exists ? route('activities.show', $activity) : route('activities.index') }}" class="btn btn-ghost">Cancel</a>
            <button class="btn btn-primary">Save</button>
        </x-slot:footer>
    </x-panel>
</x-layouts.app>
