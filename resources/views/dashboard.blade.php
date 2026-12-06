<x-layouts.app title="Dashboard">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold">{{ today()->format('l, j F Y') }}</h2>
            <p class="text-base-content/70">
                @if ($isSchoolDay)
                    School day. Pupils who arrive after {{ $lateCutoff }} are late.
                @else
                    Not a school day{{ $day?->label ? ': ' . $day->label : '' }}. Nobody counts as absent today.
                @endif
            </p>
        </div>
        <a href="{{ route('dashboard.export') }}" class="btn">Export today (CSV)</a>
    </div>

    <div class="stats stats-vertical w-full bg-base-100 shadow-sm sm:stats-horizontal">
        <div class="stat">
            <div class="stat-title">Present</div>
            <div class="stat-value text-success">{{ $totals['present'] }}</div>
        </div>
        <div class="stat">
            <div class="stat-title">Late</div>
            <div class="stat-value text-warning">{{ $totals['late'] }}</div>
        </div>
        <div class="stat">
            <div class="stat-title">Absent</div>
            <div class="stat-value text-error">{{ $totals['absent'] }}</div>
        </div>
        <div class="stat">
            <div class="stat-title">Not yet</div>
            <div class="stat-value">{{ $totals['not_yet'] }}</div>
            <div class="stat-desc">{{ $pupils }} pupils enrolled</div>
        </div>
    </div>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
            <h2 class="card-title">Today by class</h2>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Class teacher</th>
                            <th>Present</th>
                            <th>Late</th>
                            <th>Absent</th>
                            <th>Not yet</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($classes as $class)
                            <tr>
                                <td class="whitespace-nowrap font-medium">{{ $class['classroom']->name }}</td>
                                <td>{{ $class['classroom']->teacher?->name ?? 'None' }}</td>
                                <td>{{ $class['sheet']['counts']['present'] }}</td>
                                <td>{{ $class['sheet']['counts']['late'] }}</td>
                                <td>{{ $class['sheet']['counts']['absent'] }}</td>
                                <td>{{ $class['sheet']['counts']['not_yet'] }}</td>
                                <td class="text-right">
                                    <a href="{{ route('attendance.index', ['classroom_id' => $class['classroom']->id]) }}" class="btn btn-sm">Open</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-base-content/70">No classes this year yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($recent->isNotEmpty())
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <h2 class="card-title">Recent changes</h2>
                    <a href="{{ route('audit-log.index') }}" class="link link-hover text-sm">Full audit log</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="table">
                        <tbody>
                            @foreach ($recent as $log)
                                <tr>
                                    <td class="whitespace-nowrap text-base-content/70">{{ $log->created_at->format('j M, g:i A') }}</td>
                                    <td>{{ $log->actionLabel() }}</td>
                                    <td>{{ $log->subjectLabel() }}</td>
                                    <td>{{ $log->changeSummary() }}</td>
                                    <td>{{ $log->user->name }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</x-layouts.app>
