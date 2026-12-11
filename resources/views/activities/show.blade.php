<x-layouts.app :title="$activity->title" :crumbs="['Activities' => route('activities.index')]">
    <x-slot:description>
        {{ ucfirst($activity->level->value) }} level, {{ Date::parse($activity->held_on)->format('j F Y') }}. Added by {{ $activity->creator->name }}.
    </x-slot:description>
    @if ($activity->editableBy(auth()->user()))
        <x-slot:actions>
            <form method="POST" action="{{ route('activities.destroy', $activity) }}" onsubmit="return confirm('Delete this activity and its list of pupils?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-ghost">Delete</button>
            </form>
            <a href="{{ route('activities.edit', $activity) }}" class="btn">Edit</a>
        </x-slot:actions>
    @endif

    <x-panel title="Pupils who took part" :description="$participants->count() . ' ' . Str::plural('pupil', $participants->count()) . '. Leave the achievement empty for taking part.'">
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
                            <td class="whitespace-nowrap">{{ $student->currentEnrolment?->classroom?->name }}</td>
                            @if ($mine->contains($student->id))
                                <td>
                                    <form method="POST" action="{{ route('activities.students.store', $activity) }}" class="join">
                                        @csrf
                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                        <input type="text" name="achievement" value="{{ $student->pivot->achievement }}" maxlength="100" placeholder="Took part" aria-label="Achievement of {{ $student->name }}" class="input input-sm join-item w-44">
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
                            @else
                                <td>{{ $student->pivot->achievement ?? 'Took part' }}</td>
                                <td></td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-base-content/60">No pupils added yet. Add the first one below.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pupils->isNotEmpty())
            <form method="POST" action="{{ route('activities.students.store', $activity) }}" class="flex flex-wrap items-end gap-x-3 gap-y-1 border-t border-base-content/10 px-4 pt-2 pb-4">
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
                <button class="btn btn-primary mb-1">Add pupil</button>
            </form>
        @endif
    </x-panel>
</x-layouts.app>
