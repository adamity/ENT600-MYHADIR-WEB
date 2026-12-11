<x-layouts.app title="Attendance">
    <x-slot:description>
        @if ($classroom)
            {{ $classroom->name }}, {{ Date::parse($date)->format('l j F Y') }}. Pupils who arrive after {{ $sheet['late_cutoff'] }} are late.
        @else
            Pick a class and a day.
        @endif
    </x-slot:description>

    <form method="GET" class="flex flex-wrap items-center gap-2">
        <label class="select w-full sm:w-auto">
            <span class="label">Class</span>
            <select name="classroom_id">
                @foreach ($classrooms as $option)
                    <option value="{{ $option->id }}" @selected($option->id === $classroom?->id)>{{ $option->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="input w-full sm:w-auto">
            <span class="label">Date</span>
            <input type="date" name="date" value="{{ $date }}" max="{{ today()->toDateString() }}">
        </label>
        <button class="btn">Show</button>
    </form>

    @if (! $classroom)
        <div role="alert" class="alert border-base-content/10 bg-base-100">
            {{ auth()->user()->role === \App\Enums\Role::Admin ? 'No classes for ' . substr($date, 0, 4) . ' yet.' : "You aren't assigned to a class yet. The school office sets this on each class page." }}
        </div>
    @else
        @unless ($sheet['is_school_day'])
            <div role="status" class="alert border-base-content/10 bg-base-100">
                <span class="size-2.5 rounded-xs bg-info"></span>
                <span>Not a school day. Scans still save, but nobody counts as absent.</span>
            </div>
        @endunless

        <section class="card flex-row flex-wrap items-end gap-x-12 gap-y-5 border border-base-content/10 bg-base-100 p-4 sm:p-6">
            <div>
                <h2 class="text-sm font-medium text-base-content/60">In class</h2>
                <p class="mt-1 flex items-baseline gap-2">
                    <span class="text-5xl leading-none font-semibold tracking-tight tabular-nums">{{ $sheet['counts']['present'] + $sheet['counts']['late'] }}</span>
                    <span class="text-base-content/60">of {{ $sheet['pupils']->count() }}</span>
                </p>
            </div>
            <div class="min-w-0 flex-1 space-y-4">
                <x-register :pupils="$sheet['pupils']" large />
                <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm">
                    @foreach (['present', 'late', 'absent', 'not_yet'] as $status)
                        <x-status :status="$status" :count="$sheet['counts'][$status]" />
                    @endforeach
                </div>
            </div>
        </section>

        <x-panel title="Pupils" description="Use Mark for a pupil without their card, or for an absence with a reason.">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Pupil</th>
                            <th class="hidden sm:table-cell">Student no</th>
                            <th>Status</th>
                            <th class="hidden sm:table-cell">Arrived</th>
                            <th class="hidden md:table-cell">How</th>
                            <th class="hidden lg:table-cell">Reason</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sheet['pupils'] as $row)
                            <tr>
                                <td class="font-medium">{{ $row['student']->name }}</td>
                                <td class="hidden whitespace-nowrap tabular-nums sm:table-cell">{{ $row['student']->student_no }}</td>
                                <td>
                                    <x-status :status="$row['status']" />
                                    <span class="block text-base-content/60 tabular-nums sm:hidden">{{ \App\Models\Attendance::clock($row['checked_in_at']) }}</span>
                                </td>
                                <td class="hidden whitespace-nowrap tabular-nums sm:table-cell">{{ \App\Models\Attendance::clock($row['checked_in_at']) }}</td>
                                <td class="hidden whitespace-nowrap md:table-cell">{{ ['qr' => 'QR scan', 'manual' => 'Manual'][$row['method']] ?? '' }}</td>
                                <td class="hidden text-base-content/60 lg:table-cell">{{ $row['reason'] }}</td>
                                <td class="text-right">
                                    @if ($row['attendance_id'])
                                        @include('attendance.partials.edit')
                                    @else
                                        @include('attendance.partials.mark')
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-base-content/60">No pupils enrolled in this class on this day.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-panel>
    @endif
</x-layouts.app>
