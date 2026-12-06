<x-layouts.app title="Students">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <x-field label="Search">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Name or student no" class="input">
            </x-field>
            <x-field label="Class">
                <select name="classroom_id" class="select">
                    <option value="">All classes</option>
                    @foreach ($classrooms as $option)
                        <option value="{{ $option->id }}" @selected((string) $option->id === request('classroom_id'))>{{ $option->name }}</option>
                    @endforeach
                </select>
            </x-field>
            <button class="btn mb-1">Search</button>
        </form>
        <a href="{{ route('students.create') }}" class="btn btn-primary mb-1">Add pupil</a>
    </div>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student no</th>
                            <th>Name</th>
                            <th>Class</th>
                            <th>Parents linked</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <td class="whitespace-nowrap">{{ $student->student_no }}</td>
                                <td class="font-medium">{{ $student->name }}</td>
                                <td>
                                    {{ $student->currentEnrolment?->classroom?->name ?? 'No class' }}
                                    @if ($student->currentEnrolment?->left_on)
                                        <span class="badge badge-ghost badge-sm">Left</span>
                                    @endif
                                </td>
                                <td>{{ $student->guardians_count }}</td>
                                <td class="text-right">
                                    <a href="{{ route('students.show', $student) }}" class="btn btn-sm">Open</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-base-content/70">No pupils found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-pager :paginator="$students" />
        </div>
    </div>
</x-layouts.app>
