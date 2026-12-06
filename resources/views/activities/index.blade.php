<x-layouts.app title="Activities">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-base-content/70">School events and co-curricular, with each pupil's achievement.</p>
        <a href="{{ route('activities.create') }}" class="btn btn-primary">New activity</a>
    </div>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Activity</th>
                            <th>Level</th>
                            <th>Pupils</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($activities as $activity)
                            <tr>
                                <td class="whitespace-nowrap">{{ Date::parse($activity->held_on)->format('j M Y') }}</td>
                                <td class="font-medium">{{ $activity->title }}</td>
                                <td><span class="badge badge-outline">{{ ucfirst($activity->level->value) }}</span></td>
                                <td>{{ $activity->students_count }}</td>
                                <td class="text-right">
                                    <a href="{{ route('activities.show', $activity) }}" class="btn btn-sm">Open</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-base-content/70">No activities yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
