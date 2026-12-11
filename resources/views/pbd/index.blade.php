<x-layouts.app title="PBD">
    <x-slot:description>Pentaksiran Bilik Darjah. Give each pupil a TP from 1 (lowest) to 6 (highest), twice a year.</x-slot:description>

    <form method="GET" class="flex flex-wrap items-center gap-2">
        <label class="select w-full sm:w-auto">
            <span class="label">Class</span>
            <select name="classroom_id">
                @foreach ($classrooms as $option)
                    <option value="{{ $option->id }}" @selected($option->id === $classroom?->id)>{{ $option->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="select w-full sm:w-auto">
            <span class="label">Subject</span>
            <select name="subject_id">
                @foreach ($subjects as $option)
                    <option value="{{ $option->id }}" @selected($option->id === $subject?->id)>{{ $option->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="select w-full sm:w-auto">
            <span class="label">Period</span>
            <select name="period">
                <option value="mid_year" @selected($period->value === 'mid_year')>Mid year</option>
                <option value="end_year" @selected($period->value === 'end_year')>End of year</option>
            </select>
        </label>
        <button class="btn">Show</button>
    </form>

    @if (! $classroom || ! $subject)
        <div role="alert" class="alert border-base-content/10 bg-base-100">
            {{ auth()->user()->role === \App\Enums\Role::Admin ? 'Add a class and a subject first.' : "You don't teach a subject in a class yet. The school office sets this on each class page." }}
        </div>
    @else
        <x-panel as="form" method="POST" action="{{ route('pbd.store') }}"
            :title="$subject->name . ', ' . $classroom->name"
            :description="($period->value === 'mid_year' ? 'Mid year' : 'End of year') . ' ' . $year . '. Pupils with no TP picked are skipped.'">
            @csrf
            <input type="hidden" name="classroom_id" value="{{ $classroom->id }}">
            <input type="hidden" name="subject_id" value="{{ $subject->id }}">
            <input type="hidden" name="period" value="{{ $period->value }}">

            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Pupil</th>
                            <th>TP</th>
                            <th class="w-1/2">Comment</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pupils as $pupil)
                            @php($record = $records->get($pupil->id))
                            <tr>
                                <td class="font-medium">{{ $pupil->name }}</td>
                                <td>
                                    <div class="join" role="radiogroup" aria-label="TP for {{ $pupil->name }}">
                                        @foreach (range(1, 6) as $tp)
                                            <input type="radio" name="tp[{{ $pupil->id }}]" value="{{ $tp }}" aria-label="{{ $tp }}"
                                                class="join-item btn btn-sm w-9" @checked((int) $record?->tp_level === $tp)>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <input type="text" name="comment[{{ $pupil->id }}]" value="{{ $record?->comment }}" maxlength="255" aria-label="Comment for {{ $pupil->name }}" class="input input-sm w-full min-w-48">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-base-content/60">No pupils in this class.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-slot:footer>
                <button class="btn btn-primary">Save TP</button>
            </x-slot:footer>
        </x-panel>
    @endif
</x-layouts.app>
