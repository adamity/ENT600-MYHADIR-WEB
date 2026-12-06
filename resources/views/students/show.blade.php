<x-layouts.app :title="$student->name">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold">{{ $student->name }}</h2>
            <p class="text-base-content/70">{{ $student->student_no }}, {{ $current?->classroom->name ?? 'no class in ' . $year }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('students.edit', $student) }}" class="btn">Edit</a>
            <a href="{{ route('students.card', $student) }}" target="_blank" class="btn btn-primary">Print QR card</a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ route('students.enrol', $student) }}" class="card bg-base-100 shadow-sm">
            @csrf
            @method('PUT')
            <div class="card-body">
                <h3 class="card-title">Class in {{ $year }}</h3>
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
                <div class="card-actions justify-end">
                    <button class="btn btn-primary">Save class</button>
                </div>

                @if ($student->enrolments->where('academic_year', '!=', $year)->isNotEmpty())
                    <div class="divider my-1"></div>
                    <p class="text-sm font-medium">Earlier years</p>
                    <ul class="text-sm text-base-content/70">
                        @foreach ($student->enrolments->where('academic_year', '!=', $year) as $enrolment)
                            <li>{{ $enrolment->academic_year }}: {{ $enrolment->classroom->name }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </form>

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h3 class="card-title">QR card</h3>
                <div class="flex items-center gap-4">
                    <img src="{{ $student->qrImage() }}" alt="QR code for {{ $student->name }}" class="size-32 rounded-box bg-white p-1">
                    <div class="space-y-1">
                        <p class="text-sm text-base-content/70">Card code</p>
                        <p class="font-mono text-lg">{{ $student->qr_token }}</p>
                        <p class="text-sm text-base-content/70">The card holds this code only, no personal data.</p>
                    </div>
                </div>
                <div class="card-actions justify-end">
                    <form method="POST" action="{{ route('students.reissue-qr', $student) }}" onsubmit="return confirm('Issue a new card? The old card will stop working.')">
                        @csrf
                        <button class="btn btn-outline btn-error">Card lost: issue a new one</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h3 class="card-title">Parents</h3>
                <p class="text-sm text-base-content/70">Linked parents see this pupil in the app.</p>

                @if ($student->guardians->isNotEmpty())
                    <table class="table">
                        <tbody>
                            @foreach ($student->guardians as $guardian)
                                <tr>
                                    <td>
                                        <div class="font-medium">{{ $guardian->name }}</div>
                                        <div class="text-sm text-base-content/70">{{ $guardian->email }}</div>
                                    </td>
                                    <td>{{ ucfirst($guardian->pivot->relationship) }}</td>
                                    <td class="text-right">
                                        <form method="POST" action="{{ route('students.guardians.destroy', [$student, $guardian]) }}" onsubmit="return confirm('Unlink this parent?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-ghost btn-sm">Unlink</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                <form method="POST" action="{{ route('students.guardians.store', $student) }}" class="flex flex-wrap items-end gap-2">
                    @csrf
                    <x-field label="Parent" class="min-w-48 flex-1">
                        <select name="user_id" required class="select w-full">
                            <option value="">Pick a parent</option>
                            @foreach ($parents as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->name }} ({{ $parent->email }})</option>
                            @endforeach
                        </select>
                    </x-field>
                    <x-field label="Relationship">
                        <select name="relationship" class="select">
                            <option value="father">Father</option>
                            <option value="mother">Mother</option>
                            <option value="guardian">Guardian</option>
                        </select>
                    </x-field>
                    <button class="btn mb-1">Link</button>
                </form>
                <a href="{{ route('users.create', ['role' => 'parent']) }}" class="link link-hover text-sm">Create a parent account</a>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h3 class="card-title">Recent attendance</h3>
                <p class="text-sm text-base-content/70">Only recorded days are listed. A school day with no record counts as absent.</p>
                <table class="table table-sm">
                    <tbody>
                        @forelse ($attendances as $attendance)
                            <tr>
                                <td class="whitespace-nowrap">{{ Date::parse($attendance->date)->format('D j M') }}</td>
                                <td><x-status :status="$attendance->status->value" /></td>
                                <td>{{ \App\Models\Attendance::clock($attendance->checked_in_at) }}</td>
                                <td>{{ $attendance->reason }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-base-content/70">Nothing recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h3 class="card-title">PBD {{ $year }}</h3>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Mid year</th>
                            <th>End of year</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pbd as $subject => $levels)
                            <tr>
                                <td>{{ $subject }}</td>
                                <td>{{ isset($levels['mid_year']) ? 'TP' . $levels['mid_year'] : '' }}</td>
                                <td>{{ isset($levels['end_year']) ? 'TP' . $levels['end_year'] : '' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-base-content/70">No PBD yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h3 class="card-title">Activities</h3>
                <table class="table table-sm">
                    <tbody>
                        @forelse ($activities as $activity)
                            <tr>
                                <td class="whitespace-nowrap">{{ Date::parse($activity->held_on)->format('j M Y') }}</td>
                                <td><a href="{{ route('activities.show', $activity) }}" class="link link-hover">{{ $activity->title }}</a></td>
                                <td>{{ ucfirst($activity->level->value) }}</td>
                                <td>{{ $activity->pivot->achievement }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-base-content/70">No activities yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
