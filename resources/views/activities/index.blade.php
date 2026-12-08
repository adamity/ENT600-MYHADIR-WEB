<x-layouts.app title="Activities">
    <x-slot:description>School events and co-curricular, with each pupil's achievement.</x-slot:description>
    <x-slot:actions>
        <a href="{{ route('activities.create') }}" class="btn btn-primary">New activity</a>
    </x-slot:actions>

    <x-panel>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Activity</th>
                        <th>Date</th>
                        <th>Level</th>
                        <th class="text-right">Pupils</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activities as $activity)
                        <tr class="hover:bg-base-200/60">
                            <td><a href="{{ route('activities.show', $activity) }}" class="link link-hover font-medium">{{ $activity->title }}</a></td>
                            <td class="whitespace-nowrap tabular-nums">{{ Date::parse($activity->held_on)->format('j M Y') }}</td>
                            <td>{{ ucfirst($activity->level->value) }}</td>
                            <td class="text-right tabular-nums">{{ $activity->students_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-base-content/60">No activities yet. Add one with New activity.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel>
</x-layouts.app>
