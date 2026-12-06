<x-layouts.app title="Attendance">
    <form method="GET" class="flex flex-wrap items-end gap-3">
        <x-field label="Class">
            <select name="classroom_id" class="select">
                @foreach ($classrooms as $option)
                    <option value="{{ $option->id }}" @selected($option->id === $classroom?->id)>{{ $option->name }}</option>
                @endforeach
            </select>
        </x-field>
        <x-field label="Date">
            <input type="date" name="date" value="{{ $date }}" max="{{ today()->toDateString() }}" class="input">
        </x-field>
        <button class="btn btn-primary mb-1">Show</button>
    </form>

    @if (! $classroom)
        <div role="alert" class="alert">No classes for {{ substr($date, 0, 4) }} yet.</div>
    @else
        @unless ($sheet['is_school_day'])
            <div role="alert" class="alert alert-info">Not a school day. Scans still save, but nobody counts as absent.</div>
        @endunless

        <div class="stats stats-vertical w-full bg-base-100 shadow-sm sm:stats-horizontal">
            <div class="stat">
                <div class="stat-title">Present</div>
                <div class="stat-value text-success">{{ $sheet['counts']['present'] }}</div>
            </div>
            <div class="stat">
                <div class="stat-title">Late</div>
                <div class="stat-value text-warning">{{ $sheet['counts']['late'] }}</div>
            </div>
            <div class="stat">
                <div class="stat-title">Absent</div>
                <div class="stat-value text-error">{{ $sheet['counts']['absent'] }}</div>
            </div>
            <div class="stat">
                <div class="stat-title">Not yet</div>
                <div class="stat-value">{{ $sheet['counts']['not_yet'] }}</div>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title">{{ $classroom->name }}, {{ Date::parse($date)->format('l j F Y') }}</h2>
                <p class="text-sm text-base-content/70">
                    Late after {{ $sheet['late_cutoff'] }}. Use Mark for a pupil without their card, or absent with a reason.
                </p>
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Pupil</th>
                                <th>Student no</th>
                                <th>Status</th>
                                <th>Arrived</th>
                                <th>How</th>
                                <th>Reason</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sheet['pupils'] as $row)
                                <tr>
                                    <td class="font-medium">{{ $row['student']->name }}</td>
                                    <td class="whitespace-nowrap">{{ $row['student']->student_no }}</td>
                                    <td><x-status :status="$row['status']" /></td>
                                    <td class="whitespace-nowrap">{{ \App\Models\Attendance::clock($row['checked_in_at']) }}</td>
                                    <td>{{ ['qr' => 'QR scan', 'manual' => 'Manual'][$row['method']] ?? '' }}</td>
                                    <td>{{ $row['reason'] }}</td>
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
                                    <td colspan="7" class="text-base-content/70">No pupils enrolled in this class on this day.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</x-layouts.app>
