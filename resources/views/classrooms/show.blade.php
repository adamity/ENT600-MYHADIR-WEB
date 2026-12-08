<x-layouts.app :title="$classroom->name . ' (' . $classroom->academic_year . ')'" :heading="$classroom->name"
    :crumbs="['Classes' => route('classrooms.index', ['year' => $classroom->academic_year])]">
    <x-slot:description>
        Tahun {{ $classroom->grade }}, {{ $classroom->academic_year }}. Class teacher: {{ $classroom->teacher?->name ?? 'none yet' }}.
    </x-slot:description>
    <x-slot:actions>
        <a href="{{ route('attendance.index', ['classroom_id' => $classroom->id]) }}" class="btn">Attendance</a>
        <a href="{{ route('classrooms.edit', $classroom) }}" class="btn">Edit</a>
        <a href="{{ route('classrooms.cards', $classroom) }}" target="_blank" class="btn btn-primary">Print QR cards</a>
    </x-slot:actions>

    <x-panel title="Pupils" :description="$enrolments->count() . ' ' . Str::plural('pupil', $enrolments->count()) . ' this year.'">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Student no</th>
                        <th>Joined</th>
                        <th>Left</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrolments as $enrolment)
                        <tr class="hover:bg-base-200/60">
                            <td><a href="{{ route('students.show', $enrolment->student) }}" class="link link-hover font-medium">{{ $enrolment->student->name }}</a></td>
                            <td class="whitespace-nowrap tabular-nums">{{ $enrolment->student->student_no }}</td>
                            <td class="whitespace-nowrap tabular-nums">{{ Date::parse($enrolment->joined_on)->format('j M Y') }}</td>
                            <td class="whitespace-nowrap tabular-nums">{{ $enrolment->left_on ? Date::parse($enrolment->left_on)->format('j M Y') : '' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-base-content/60">No pupils yet. Add pupils from the Students page.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel>

    @if ($enrolments->isEmpty())
        <x-panel title="Delete class" description="Only a class with no pupils can be deleted.">
            <x-slot:actions>
                <form method="POST" action="{{ route('classrooms.destroy', $classroom) }}" onsubmit="return confirm('Delete this class?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline btn-error">Delete class</button>
                </form>
            </x-slot:actions>
        </x-panel>
    @endif
</x-layouts.app>
