@php
    $isAdmin = auth()->user()->role === \App\Enums\Role::Admin;
    $everyone = $classes->flatMap(fn(array $class) => $class['sheet']['pupils']);
    $arrived = fn(array $counts) => $counts['present'] + $counts['late'];
@endphp

<x-layouts.app title="Dashboard" :heading="today()->format('l, j F Y')">
    <x-slot:description>
        @if ($isSchoolDay)
            School day. Pupils who arrive after {{ $lateCutoff }} are late.
        @else
            Not a school day{{ $day?->label ? ': ' . $day->label : '' }}. Scans still save, but nobody counts as absent.
        @endif
    </x-slot:description>
    <x-slot:actions>
        <a href="{{ route('dashboard.export') }}" class="btn">Export today (CSV)</a>
    </x-slot:actions>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        <section class="card flex-col justify-between gap-6 border border-base-content/10 bg-base-100 p-4 sm:p-6 md:col-span-2">
            <div>
                <h2 class="text-sm font-medium text-base-content/60">{{ $isAdmin ? 'In school today' : 'In your classes today' }}</h2>
                <p class="mt-1 flex items-baseline gap-3">
                    <span class="text-6xl leading-none font-semibold tracking-tight tabular-nums">{{ $arrived($totals->all()) }}</span>
                    <span class="text-lg text-base-content/60">of {{ $everyone->count() }} pupils</span>
                </p>
            </div>
            @if ($everyone->isEmpty())
                <p class="text-sm text-base-content/60">{{ $isAdmin ? 'No pupils are enrolled in a class this year yet.' : "You aren't assigned to a class yet. The school office sets this on each class page." }}</p>
            @else
                <div class="space-y-5">
                    <x-register :pupils="$everyone" large />
                    <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm">
                        @foreach (['present', 'late', 'absent', 'not_yet'] as $status)
                            <x-status :status="$status" :count="$totals[$status]" />
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <x-panel title="Coming up" class="md:col-span-2 xl:col-span-1">
            @if ($isAdmin)
                <x-slot:actions>
                    <a href="{{ route('calendar.index') }}" class="link link-hover text-sm">Calendar</a>
                </x-slot:actions>
            @endif
            <ul class="divide-y divide-base-content/10">
                @forelse ($upcoming as $upcomingDay)
                    <li class="flex gap-4 px-4 py-3 text-sm">
                        <span class="w-20 shrink-0 text-base-content/60 tabular-nums">{{ Date::parse($upcomingDay->date)->format('D j M') }}</span>
                        <span class="min-w-0">
                            <span class="block font-medium">{{ $upcomingDay->label ?? ($upcomingDay->is_school_day ? 'School day' : 'No school') }}</span>
                            @if ($upcomingDay->label && $upcomingDay->is_school_day)
                                <span class="block text-base-content/60">School day</span>
                            @endif
                        </span>
                    </li>
                @empty
                    <li class="px-4 py-3 text-sm text-base-content/60">No holidays or changes ahead.</li>
                @endforelse
            </ul>
        </x-panel>

        @foreach ($classes as $class)
            @php($counts = $class['sheet']['counts'])
            <a href="{{ route('attendance.index', ['classroom_id' => $class['classroom']->id]) }}"
                class="card border border-base-content/10 bg-base-100 p-4 transition-colors hover:border-base-content/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <div class="flex items-baseline justify-between gap-3">
                    <h2 class="font-semibold">{{ $class['classroom']->name }}</h2>
                    <p class="text-sm whitespace-nowrap tabular-nums">
                        <span class="font-semibold">{{ $arrived($counts) }}</span>
                        <span class="text-base-content/60">of {{ $class['sheet']['pupils']->count() }}</span>
                    </p>
                </div>
                <p class="mt-1 flex items-center gap-2 text-sm text-base-content/60">
                    @if ($class['classroom']->teacher)
                        <x-avatar :name="$class['classroom']->teacher->name" class="size-5" />
                        <span class="truncate">{{ $class['classroom']->teacher->name }}</span>
                    @else
                        No class teacher
                    @endif
                </p>
                <x-register :pupils="$class['sheet']['pupils']" class="mt-4" />
                <p class="mt-3 text-sm text-base-content/60">
                    {{ collect($counts)->filter()->map(fn(int $count, string $status) => $count . ' ' . str_replace('_', ' ', $status))->join(', ') ?: 'No scans yet' }}
                </p>
            </a>
        @endforeach

        @if ($recent->isNotEmpty())
            <x-panel title="Recent changes" class="md:col-span-2 xl:col-span-3">
                <x-slot:actions>
                    <a href="{{ route('audit-log.index') }}" class="link link-hover text-sm">Audit log</a>
                </x-slot:actions>
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>When</th>
                                <th>What</th>
                                <th>Pupil or day</th>
                                <th>Change</th>
                                <th>By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recent as $log)
                                <tr>
                                    <td class="whitespace-nowrap text-base-content/60 tabular-nums">{{ $log->created_at->format('j M, g:i A') }}</td>
                                    <td class="whitespace-nowrap font-medium">{{ $log->actionLabel() }}</td>
                                    <td>{{ $log->subjectLabel() }}</td>
                                    <td class="text-base-content/60">{{ $log->changeSummary() }}</td>
                                    <td class="whitespace-nowrap">
                                        <span class="inline-flex items-center gap-2">
                                            <x-avatar :name="$log->user->name" class="size-6" />
                                            {{ $log->user->name }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-panel>
        @endif
    </div>
</x-layouts.app>
