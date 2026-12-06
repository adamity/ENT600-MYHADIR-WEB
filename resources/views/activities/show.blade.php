<x-layouts.app :title="$activity->title">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold">{{ $activity->title }}</h2>
            <p class="text-base-content/70">
                {{ ucfirst($activity->level->value) }} level, {{ Date::parse($activity->held_on)->format('j F Y') }}. Added by {{ $activity->creator->name }}.
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('activities.edit', $activity) }}" class="btn">Edit</a>
            <form method="POST" action="{{ route('activities.destroy', $activity) }}" onsubmit="return confirm('Delete this activity and its list of pupils?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline btn-error">Delete</button>
            </form>
        </div>
    </div>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <h3 class="card-title">Pupils who took part</h3>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Pupil</th>
                            <th>Class</th>
                            <th>Achievement</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($participants as $student)
                            <tr>
                                <td class="font-medium">{{ $student->name }}</td>
                                <td>{{ $student->currentEnrolment?->classroom?->name }}</td>
                                <td>
                                    <form method="POST" action="{{ route('activities.students.store', $activity) }}" class="join">
                                        @csrf
                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                        <input type="text" name="achievement" value="{{ $student->pivot->achievement }}" maxlength="100" placeholder="Took part" class="input input-sm join-item">
                                        <button class="btn btn-sm join-item">Save</button>
                                    </form>
                                </td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('activities.students.destroy', [$activity, $student]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-ghost btn-sm">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-base-content/70">No pupils added yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="divider my-1"></div>

            <form method="POST" action="{{ route('activities.students.store', $activity) }}" class="flex flex-wrap items-end gap-2">
                @csrf
                <x-field label="Add a pupil" class="min-w-64 flex-1">
                    <select name="student_id" required class="select w-full">
                        <option value="">Pick a pupil</option>
                        @foreach ($pupils as $className => $enrolments)
                            <optgroup label="{{ $className }}">
                                @foreach ($enrolments as $enrolment)
                                    <option value="{{ $enrolment->student->id }}">{{ $enrolment->student->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </x-field>
                <x-field label="Achievement">
                    <input type="text" name="achievement" maxlength="100" placeholder="2nd place" class="input">
                </x-field>
                <button class="btn btn-primary mb-1">Add</button>
            </form>
        </div>
    </div>
</x-layouts.app>
