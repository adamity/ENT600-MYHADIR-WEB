<x-layouts.app title="Calendar">
    @php($selectedDate = $selected['date'] ?? null)

    <div class="flex flex-wrap items-center gap-3">
        <div class="join">
            <a href="{{ route('calendar.index', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}" class="btn join-item">Previous</a>
            <span class="btn join-item pointer-events-none w-40">{{ $month->format('F Y') }}</span>
            <a href="{{ route('calendar.index', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}" class="btn join-item">Next</a>
        </div>
        <a href="{{ route('calendar.index') }}" class="btn btn-ghost">This month</a>
    </div>

    <div class="grid items-start gap-6 xl:grid-cols-[1fr_20rem]">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body gap-1">
                <div class="grid grid-cols-7 gap-1 pb-1 text-center text-sm text-base-content/70">
                    @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $weekday)
                        <div>{{ $weekday }}</div>
                    @endforeach
                </div>
                <div class="grid grid-cols-7 gap-1">
                    @for ($blank = 1; $blank < $month->dayOfWeekIso; $blank++)
                        <div></div>
                    @endfor
                    @foreach ($days as $day)
                        <a href="{{ route('calendar.index', ['month' => $month->format('Y-m'), 'date' => $day['date']]) }}"
                            @class([
                                'btn h-20 flex-col items-start justify-between p-2 font-normal',
                                'btn-primary' => $day['date'] === $selectedDate,
                                'btn-ghost text-base-content/50' => $day['date'] !== $selectedDate && ! $day['is_school_day'],
                                'border-primary' => $day['date'] === today()->toDateString(),
                            ])>
                            <span class="flex w-full items-center justify-between">
                                <span class="font-semibold">{{ (int) substr($day['date'], 8) }}</span>
                                @if ($day['source']?->value === 'admin')
                                    <span class="status status-warning" title="Edited by an admin"></span>
                                @endif
                            </span>
                            <span class="w-full truncate text-left text-xs" title="{{ $day['label'] }}">{{ $day['label'] }}</span>
                        </a>
                    @endforeach
                </div>
                <p class="pt-3 text-sm text-base-content/70">
                    Faded days are not school days. <span class="status status-warning"></span> means an admin changed the day.
                </p>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm">
            @if ($selected)
                <form method="POST" action="{{ route('calendar.update', $selected['date']) }}" class="card-body">
                    @csrf
                    @method('PUT')
                    <h2 class="card-title">{{ Date::parse($selected['date'])->format('l, j F Y') }}</h2>
                    <p class="text-sm text-base-content/70">
                        {{ $selected['source']?->value === 'admin' ? 'Changed by an admin.' : 'Set by the school week and public holidays.' }}
                    </p>
                    <label class="label my-2 gap-3 text-base-content">
                        <input type="checkbox" name="is_school_day" value="1" @checked($selected['is_school_day']) class="toggle toggle-primary">
                        School day
                    </label>
                    <x-field label="Label" name="label" hint="Holiday or event name, shown on the calendar.">
                        <input type="text" name="label" value="{{ old('label', $selected['label']) }}" maxlength="100" class="input w-full">
                    </x-field>
                    <div class="card-actions mt-2 justify-end">
                        <a href="{{ route('calendar.index', ['month' => $month->format('Y-m')]) }}" class="btn btn-ghost">Cancel</a>
                        <button class="btn btn-primary">Save</button>
                    </div>
                </form>
            @else
                <div class="card-body">
                    <h2 class="card-title">Pick a day to change it</h2>
                    <p>{{ $state->schoolWeek() }} are school days, except public holidays in {{ $state->value }}.</p>
                    <p>Open a weekend for a school event, or close a weekday. Changing a past day also changes who counts as absent that day.</p>
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
