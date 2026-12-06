<x-layouts.app :title="$classroom->name . ' (' . $classroom->academic_year . ')'">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold">{{ $classroom->name }}</h2>
            <p class="text-base-content/70">
                Tahun {{ $classroom->grade }}, {{ $classroom->academic_year }}. Class teacher: {{ $classroom->teacher?->name ?? 'none yet' }}.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('attendance.index', ['classroom_id' => $classroom->id]) }}" class="btn">Attendance</a>
            <a href="{{ route('classrooms.edit', $classroom) }}" class="btn">Edit</a>
            <a href="{{ route('classrooms.cards', $classroom) }}" target="_blank" class="btn btn-primary">Print QR cards</a>
        </div>
    </div>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <h3 class="card-title">Pupils</h3>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student no</th>
                            <th>Name</th>
                            <th>Joined</th>
                            <th>Left</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($enrolments as $enrolment)
                            <tr>
                                <td class="whitespace-nowrap">{{ $enrolment->student->student_no }}</td>
                                <td class="font-medium">{{ $enrolment->student->name }}</td>
                                <td>{{ Date::parse($enrolment->joined_on)->format('j M Y') }}</td>
                                <td>{{ $enrolment->left_on ? Date::parse($enrolment->left_on)->format('j M Y') : '' }}</td>
                                <td class="text-right">
                                    <a href="{{ route('students.show', $enrolment->student) }}" class="btn btn-sm">Open</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-base-content/70">No pupils yet. Add pupils from the Students page.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($enrolments->isEmpty())
        <form method="POST" action="{{ route('classrooms.destroy', $classroom) }}" onsubmit="return confirm('Delete this class?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline btn-error">Delete class</button>
        </form>
    @endif
</x-layouts.app>
