<x-layouts.app title="Classes">
    <x-slot:description>Each class belongs to one school year. Open a class to see its pupils and print their QR cards.</x-slot:description>
    <x-slot:actions>
        <a href="{{ route('classrooms.create') }}" class="btn btn-primary">Add class</a>
    </x-slot:actions>

    <div role="tablist" class="tabs tabs-box w-fit">
        @foreach ($years as $option)
            <a role="tab" href="{{ route('classrooms.index', ['year' => $option]) }}" @class(['tab', 'tab-active' => $option === $year]) @if ($option === $year) aria-selected="true" @endif>{{ $option }}</a>
        @endforeach
    </div>

    <x-panel>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Class</th>
                        <th>Year</th>
                        <th>Class teacher</th>
                        <th class="text-right">Pupils</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($classrooms as $classroom)
                        <tr class="hover:bg-base-200/60">
                            <td><a href="{{ route('classrooms.show', $classroom) }}" class="link link-hover font-medium whitespace-nowrap">{{ $classroom->name }}</a></td>
                            <td class="whitespace-nowrap">Tahun {{ $classroom->grade }}</td>
                            <td>
                                @if ($classroom->teacher)
                                    <span class="inline-flex items-center gap-2">
                                        <x-avatar :name="$classroom->teacher->name" class="size-6" />
                                        {{ $classroom->teacher->name }}
                                    </span>
                                @else
                                    None
                                @endif
                            </td>
                            <td class="text-right tabular-nums">{{ $classroom->pupils_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-base-content/60">No classes for {{ $year }} yet. Add one with Add class.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel>
</x-layouts.app>
