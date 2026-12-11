@php($earlier = $student->enrolments->where('academic_year', '!=', $year))

<x-layouts.app :title="$student->name" :crumbs="['Students' => route('students.index')]">
    <x-slot:description>
        Student no {{ $student->student_no }}. {{ $current ? $current->classroom->name . ', ' . $year : 'No class in ' . $year }}.
    </x-slot:description>
    <x-slot:actions>
        <a href="{{ route('students.edit', $student) }}" class="btn">Edit</a>
        <a href="{{ route('students.card', $student) }}" target="_blank" class="btn btn-primary">Print QR card</a>
    </x-slot:actions>

    <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            <x-panel title="Recent attendance" description="Only recorded days are listed. A school day with no record counts as absent.">
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Arrived</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($attendances as $attendance)
                                <tr>
                                    <td class="whitespace-nowrap tabular-nums">{{ Date::parse($attendance->date)->format('D j M') }}</td>
                                    <td><x-status :status="$attendance->status->value" /></td>
                                    <td class="whitespace-nowrap tabular-nums">{{ \App\Models\Attendance::clock($attendance->checked_in_at) }}</td>
                                    <td class="text-base-content/60">{{ $attendance->reason }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-base-content/60">Nothing recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-panel>

            <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-2">
                <x-panel :title="'PBD ' . $year">
                    <div class="overflow-x-auto">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th class="text-right">Mid year</th>
                                    <th class="text-right">End of year</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pbd as $subject => $levels)
                                    <tr>
                                        <td>{{ $subject }}</td>
                                        <td class="text-right tabular-nums">{{ isset($levels['mid_year']) ? 'TP' . $levels['mid_year'] : '' }}</td>
                                        <td class="text-right tabular-nums">{{ isset($levels['end_year']) ? 'TP' . $levels['end_year'] : '' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-base-content/60">No PBD yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-panel>

                <x-panel title="Activities">
                    <ul class="divide-y divide-base-content/10">
                        @forelse ($activities as $activity)
                            <li class="px-4 py-3 text-sm">
                                <div class="flex items-baseline justify-between gap-3">
                                    <a href="{{ route('activities.show', $activity) }}" class="link link-hover font-medium">{{ $activity->title }}</a>
                                    <span class="shrink-0 text-base-content/60 tabular-nums">{{ Date::parse($activity->held_on)->format('j M Y') }}</span>
                                </div>
                                <p class="text-base-content/60">{{ ucfirst($activity->level->value) }} level{{ $activity->pivot->achievement ? ', ' . $activity->pivot->achievement : '' }}</p>
                            </li>
                        @empty
                            <li class="px-4 py-3 text-sm text-base-content/60">No activities yet.</li>
                        @endforelse
                    </ul>
                </x-panel>
            </div>
        </div>

        <div class="space-y-4">
            <x-panel title="QR card">
                <div class="flex items-center gap-4 p-4">
                    <img src="{{ $student->qrImage() }}" alt="QR code for {{ $student->name }}" class="size-28 shrink-0 rounded-field bg-white p-1">
                    <div class="min-w-0 space-y-1 text-sm">
                        <p class="text-base-content/60">Card code</p>
                        <p class="font-mono text-lg">{{ $student->qr_token }}</p>
                        <p class="text-base-content/60">The card holds this code only, no personal data.</p>
                    </div>
                </div>
                <x-slot:footer>
                    <form method="POST" action="{{ route('students.reissue-qr', $student) }}" onsubmit="return confirm('Issue a new card? The old card will stop working.')">
                        @csrf
                        <button class="btn btn-sm btn-outline btn-error">Card lost: issue a new one</button>
                    </form>
                </x-slot:footer>
            </x-panel>

            <x-panel as="form" method="POST" action="{{ route('students.enrol', $student) }}" :title="'Class in ' . $year">
                @csrf
                @method('PUT')
                <div class="px-4 pt-2 pb-4">
                    <x-field label="Class" name="classroom_id">
                        <select name="classroom_id" required class="select w-full">
                            @unless ($current)
                                <option value="">Pick a class</option>
                            @endunless
                            @foreach ($classrooms as $option)
                                <option value="{{ $option->id }}" @selected($option->id === $current?->classroom_id)>{{ $option->name }}</option>
                            @endforeach
                        </select>
                    </x-field>
                    <div class="grid grid-cols-2 gap-3">
                        <x-field label="Joined on" name="joined_on">
                            <input type="date" name="joined_on" value="{{ $current?->joined_on ?? today()->toDateString() }}" required class="input w-full">
                        </x-field>
                        <x-field label="Left on" name="left_on" hint="Only if the pupil left.">
                            <input type="date" name="left_on" value="{{ $current?->left_on }}" class="input w-full">
                        </x-field>
                    </div>
                    @if ($earlier->isNotEmpty())
                        <p class="mt-3 text-sm text-base-content/60">
                            Earlier: {{ $earlier->map(fn($enrolment) => $enrolment->classroom->name . ' (' . $enrolment->academic_year . ')')->join(', ') }}
                        </p>
                    @endif
                </div>
                <x-slot:footer>
                    <button class="btn btn-primary btn-sm">Save class</button>
                </x-slot:footer>
            </x-panel>

            <x-panel title="Parents" description="Linked parents see this pupil in the app.">
                @if ($student->guardians->isNotEmpty())
                    <ul class="divide-y divide-base-content/10 border-b border-base-content/10">
                        @foreach ($student->guardians as $guardian)
                            <li class="flex items-center justify-between gap-3 px-4 py-3 text-sm">
                                <div class="flex min-w-0 items-center gap-3">
                                    <x-avatar :name="$guardian->name" class="size-8" />
                                    <div class="min-w-0">
                                        <p class="font-medium">{{ $guardian->name }}</p>
                                        <p class="truncate text-base-content/60">{{ ucfirst($guardian->pivot->relationship) }}, {{ $guardian->email }}</p>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('students.guardians.destroy', [$student, $guardian]) }}" onsubmit="return confirm('Unlink this parent?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-ghost btn-sm">Unlink</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <form method="POST" action="{{ route('students.guardians.store', $student) }}" class="px-4 pt-2 pb-4">
                    @csrf
                    {{-- The browser filters this list as you type. Options hold the email because names can repeat. --}}
                    <x-field label="Parent" name="email">
                        <input type="text" name="email" list="parent-list" value="{{ old('email') }}" required autocomplete="off" placeholder="Type a name or email" class="input w-full">
                        <datalist id="parent-list">
                            @foreach ($parents as $parent)
                                <option value="{{ $parent->email }}">{{ $parent->name }}</option>
                            @endforeach
                        </datalist>
                    </x-field>
                    <div class="flex items-end gap-2">
                        <x-field label="Relationship" class="flex-1">
                            <select name="relationship" class="select w-full">
                                <option value="father">Father</option>
                                <option value="mother">Mother</option>
                                <option value="guardian">Guardian</option>
                            </select>
                        </x-field>
                        <button class="btn mb-1">Link</button>
                    </div>
                    <a href="{{ route('users.create', ['role' => 'parent']) }}" class="link link-hover mt-2 inline-block text-sm">Create a parent account</a>
                </form>
            </x-panel>
        </div>
    </div>
</x-layouts.app>
