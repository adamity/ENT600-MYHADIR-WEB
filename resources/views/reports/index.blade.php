<x-layouts.app title="Reports">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <x-field label="Class">
                <select name="classroom_id" class="select">
                    @foreach ($classrooms as $option)
                        <option value="{{ $option->id }}" @selected($option->id === $classroom?->id)>{{ $option->name }}</option>
                    @endforeach
                </select>
            </x-field>
            <x-field label="Month">
                <input type="month" name="month" value="{{ $month }}" max="{{ now()->format('Y-m') }}" class="input">
            </x-field>
            <button class="btn btn-primary mb-1">Show</button>
        </form>
        @if ($classroom)
            <a href="{{ route('reports.export', ['classroom_id' => $classroom->id, 'month' => $month]) }}" class="btn mb-1">Export (CSV)</a>
        @endif
    </div>

    @if (! $classroom)
        <div role="alert" class="alert">No classes for {{ substr($month, 0, 4) }}.</div>
    @else
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title">Monthly attendance, {{ $classroom->name }}, {{ Date::parse($month . '-01')->format('F Y') }}</h2>
                <p class="text-sm text-base-content/70">
                    {{ $schoolDays->count() }} school days so far. Today is not counted until it is recorded.
                </p>
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student no</th>
                                <th>Name</th>
                                <th>School days</th>
                                <th>Present</th>
                                <th>Late</th>
                                <th>Absent</th>
                                <th>Attendance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $row)
                                <tr>
                                    <td class="whitespace-nowrap">{{ $row['student']->student_no }}</td>
                                    <td class="font-medium">{{ $row['student']->name }}</td>
                                    <td>{{ $row['days'] }}</td>
                                    <td>{{ $row['present'] }}</td>
                                    <td>{{ $row['late'] }}</td>
                                    <td>{{ $row['absent'] }}</td>
                                    <td @class(['text-error font-medium' => $row['rate'] !== null && $row['rate'] < 90])>
                                        {{ $row['rate'] === null ? '' : $row['rate'] . '%' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-base-content/70">No pupils in this class.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</x-layouts.app>
