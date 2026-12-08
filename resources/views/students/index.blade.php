@php($filtered = request()->filled('q') || request()->filled('classroom_id'))

<x-layouts.app title="Students">
    <x-slot:description>
        {{ $students->total() }} {{ Str::plural('pupil', $students->total()) }}{{ $filtered ? ' found' : '' }}. Search by name or student no.
    </x-slot:description>
    <x-slot:actions>
        <a href="{{ route('students.create') }}" class="btn btn-primary">Add pupil</a>
    </x-slot:actions>

    <form method="GET" class="flex flex-wrap items-center gap-2">
        <label class="input w-full sm:w-72">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 opacity-50" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z" />
            </svg>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Name or student no" aria-label="Search pupils">
        </label>
        <label class="select w-full sm:w-auto">
            <span class="label">Class</span>
            <select name="classroom_id">
                <option value="">All classes</option>
                @foreach ($classrooms as $option)
                    <option value="{{ $option->id }}" @selected((string) $option->id === request('classroom_id'))>{{ $option->name }}</option>
                @endforeach
            </select>
        </label>
        <button class="btn">Search</button>
        @if ($filtered)
            <a href="{{ route('students.index') }}" class="btn btn-ghost">Clear</a>
        @endif
    </form>

    <x-panel>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Student no</th>
                        <th>Class</th>
                        <th class="hidden text-right sm:table-cell">Parents linked</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr class="hover:bg-base-200/60">
                            <td><a href="{{ route('students.show', $student) }}" class="link link-hover font-medium">{{ $student->name }}</a></td>
                            <td class="whitespace-nowrap tabular-nums">{{ $student->student_no }}</td>
                            <td class="whitespace-nowrap">
                                {{ $student->currentEnrolment?->classroom?->name ?? 'No class' }}
                                @if ($student->currentEnrolment?->left_on)
                                    <span class="badge badge-ghost badge-sm ms-1">Left</span>
                                @endif
                            </td>
                            <td class="hidden text-right tabular-nums sm:table-cell">{{ $student->guardians_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-base-content/60">
                                {{ $filtered ? 'No pupils match. Try another name, student no or class.' : 'No pupils yet. Add the first one with Add pupil.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pager :paginator="$students" />
    </x-panel>
</x-layouts.app>
