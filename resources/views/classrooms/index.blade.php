<x-layouts.app title="Classes">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div role="tablist" class="tabs tabs-box">
            @foreach ($years as $option)
                <a role="tab" href="{{ route('classrooms.index', ['year' => $option]) }}" @class(['tab', 'tab-active' => $option === $year])>{{ $option }}</a>
            @endforeach
        </div>
        <a href="{{ route('classrooms.create') }}" class="btn btn-primary">Add class</a>
    </div>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Year</th>
                            <th>Class teacher</th>
                            <th>Pupils</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($classrooms as $classroom)
                            <tr>
                                <td class="font-medium">{{ $classroom->name }}</td>
                                <td>Tahun {{ $classroom->grade }}</td>
                                <td>{{ $classroom->teacher?->name ?? 'None' }}</td>
                                <td>{{ $classroom->pupils_count }}</td>
                                <td class="text-right">
                                    <a href="{{ route('classrooms.show', $classroom) }}" class="btn btn-sm">Open</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-base-content/70">No classes for {{ $year }} yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
