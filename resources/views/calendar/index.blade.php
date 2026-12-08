<x-layouts.app title="Calendar">
    @php($selectedDate = $selected['date'] ?? null)
    <x-slot:description>
        {{ $state->schoolWeek() }} are school days, except public holidays in {{ $state->value }}. Pick a day to change it.
    </x-slot:description>

    <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-[1fr_20rem]">
        <x-panel :title="$month->format('F Y')">
            <x-slot:actions>
                <a href="{{ route('calendar.index') }}" class="btn btn-ghost btn-sm">This month</a>
                <div class="join">
                    <a href="{{ route('calendar.index', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}" class="btn btn-sm join-item">Previous</a>
                    <a href="{{ route('calendar.index', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}" class="btn btn-sm join-item">Next</a>
                </div>
            </x-slot:actions>

            <div class="grid grid-cols-7 border-b border-base-content/10 text-sm text-base-content/60">
                @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $weekday)
                    <div class="px-2 py-2">{{ $weekday }}</div>
                @endforeach
            </div>
            <div class="grid grid-cols-7 gap-px border-b border-base-content/10 bg-base-content/10">
                @for ($blank = 1; $blank < $month->dayOfWeekIso; $blank++)
                    <div class="bg-base-100"></div>
                @endfor
                @foreach ($days as $day)
                    @php($isToday = $day['date'] === today()->toDateString())
                    <a href="{{ route('calendar.index', ['month' => $month->format('Y-m'), 'date' => $day['date']]) }}"
                        @if ($day['date'] === $selectedDate) aria-current="date" @endif
                        @class([
                            'flex min-h-14 flex-col gap-1 p-2 text-sm transition-colors focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-primary sm:min-h-24',
                            'bg-base-100 hover:bg-base-200' => $day['is_school_day'],
                            'bg-base-200 text-base-content/60 hover:bg-base-300' => ! $day['is_school_day'],
                            'outline-2 -outline-offset-2 outline-primary' => $day['date'] === $selectedDate,
                        ])>
                        <span class="flex items-center justify-between gap-1">
                            <span @class([
                                'grid size-6 place-items-center rounded-full tabular-nums',
                                'bg-primary font-semibold text-primary-content' => $isToday,
                                'font-medium' => ! $isToday,
                            ])>{{ (int) substr($day['date'], 8) }}</span>
                            @if ($day['source']?->value === 'admin')
                                <span class="size-2 rounded-xs bg-warning" title="Changed by an admin"></span>
                            @endif
                        </span>
                        @if ($day['label'])
                            <span class="hidden text-xs leading-snug sm:line-clamp-2" title="{{ $day['label'] }}">{{ $day['label'] }}</span>
                        @endif
                    </a>
                @endforeach
                @for ($blank = ($month->dayOfWeekIso - 1 + $days->count()) % 7; $blank > 0 && $blank < 7; $blank++)
                    <div class="bg-base-100"></div>
                @endfor
            </div>
            <div class="flex flex-wrap gap-x-6 gap-y-2 px-4 py-3 text-sm text-base-content/60">
                <span class="flex items-center gap-2"><span class="size-2.5 rounded-xs border border-base-content/20 bg-base-200"></span>Not a school day</span>
                <span class="flex items-center gap-2"><span class="size-2.5 rounded-xs bg-warning"></span>Changed by an admin</span>
                <span class="flex items-center gap-2"><span class="size-2.5 rounded-full bg-primary"></span>Today</span>
            </div>
        </x-panel>

        <div class="space-y-4">
            @if ($selected)
                <x-panel as="form" method="POST" action="{{ route('calendar.update', $selected['date']) }}"
                    :title="Date::parse($selected['date'])->format('l, j F Y')"
                    :description="$selected['source']?->value === 'admin' ? 'Changed by an admin.' : 'Set by the school week and public holidays.'">
                    @csrf
                    @method('PUT')
                    <div class="px-4 pt-3 pb-4">
                        <label class="label gap-3 text-base-content">
                            <input type="checkbox" name="is_school_day" value="1" @checked($selected['is_school_day']) class="toggle toggle-primary">
                            School day
                        </label>
                        <x-field label="Label" name="label" hint="Holiday or event name, shown on the calendar." class="mt-2">
                            <input type="text" name="label" value="{{ old('label', $selected['label']) }}" maxlength="100" class="input w-full">
                        </x-field>
                    </div>
                    <x-slot:footer>
                        <a href="{{ route('calendar.index', ['month' => $month->format('Y-m')]) }}" class="btn btn-ghost btn-sm">Cancel</a>
                        <button class="btn btn-primary btn-sm">Save day</button>
                    </x-slot:footer>
                </x-panel>
            @else
                <x-panel title="Change a day">
                    <div class="space-y-2 p-4 text-sm text-base-content/60">
                        <p>Open a weekend for a school event, or close a weekday.</p>
                        <p>Changing a past day also changes who counts as absent that day.</p>
                    </div>
                </x-panel>
            @endif

        </div>
    </div>
</x-layouts.app>
