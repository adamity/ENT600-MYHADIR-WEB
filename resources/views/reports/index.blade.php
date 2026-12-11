<x-layouts.app title="Reports">
    <x-slot:description>Monthly attendance per class. Pupils below 90% are flagged.</x-slot:description>
    @if ($classroom)
        <x-slot:actions>
            <a href="{{ route('reports.export', ['classroom_id' => $classroom->id, 'month' => $month]) }}" class="btn">Export (CSV)</a>
        </x-slot:actions>
    @endif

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
            <span class="label">Month</span>
            <input type="month" name="month" value="{{ $month }}" max="{{ now()->format('Y-m') }}">
        </label>
        <button class="btn">Show</button>
    </form>

    @if (! $classroom)
        <div role="alert" class="alert border-base-content/10 bg-base-100">
            {{ auth()->user()->role === \App\Enums\Role::Admin ? 'No classes for ' . substr($month, 0, 4) . '.' : "You aren't assigned to a class yet. The school office sets this on each class page." }}
        </div>
    @else
        <x-panel :title="$classroom->name . ', ' . Date::parse($month . '-01')->format('F Y')"
            :description="$schoolDays->count() . ' school days so far. Today counts once it is recorded.'">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th class="hidden md:table-cell">Student no</th>
                            <th class="text-right">School days</th>
                            <th class="text-right">Present</th>
                            <th class="text-right">Late</th>
                            <th class="text-right">Absent</th>
                            <th class="text-right">Attendance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            @php($low = $row['rate'] !== null && $row['rate'] < 90)
                            <tr>
                                <td class="font-medium">{{ $row['student']->name }}</td>
                                <td class="hidden whitespace-nowrap tabular-nums md:table-cell">{{ $row['student']->student_no }}</td>
                                <td class="text-right tabular-nums">{{ $row['days'] }}</td>
                                <td class="text-right tabular-nums">{{ $row['present'] }}</td>
                                <td class="text-right tabular-nums">{{ $row['late'] }}</td>
                                <td class="text-right tabular-nums">{{ $row['absent'] }}</td>
                                <td class="text-right tabular-nums">
                                    @if ($row['rate'] !== null)
                                        <span @class(['inline-flex items-center gap-2', 'font-semibold' => $low]) @if ($low) title="Below 90%" @endif>
                                            @if ($low)
                                                <span class="size-2.5 rounded-xs bg-error"></span>
                                            @endif
                                            {{ $row['rate'] }}%
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-base-content/60">No pupils in this class.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-panel>
    @endif
</x-layouts.app>
