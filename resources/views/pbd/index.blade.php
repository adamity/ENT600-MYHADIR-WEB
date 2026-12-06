<x-layouts.app title="PBD">
    <form method="GET" class="flex flex-wrap items-end gap-3">
        <x-field label="Class">
            <select name="classroom_id" class="select">
                @foreach ($classrooms as $option)
                    <option value="{{ $option->id }}" @selected($option->id === $classroom?->id)>{{ $option->name }}</option>
                @endforeach
            </select>
        </x-field>
        <x-field label="Subject">
            <select name="subject_id" class="select">
                @foreach ($subjects as $option)
                    <option value="{{ $option->id }}" @selected($option->id === $subject?->id)>{{ $option->name }}</option>
                @endforeach
            </select>
        </x-field>
        <x-field label="Period">
            <select name="period" class="select">
                <option value="mid_year" @selected($period->value === 'mid_year')>Mid year</option>
                <option value="end_year" @selected($period->value === 'end_year')>End of year</option>
            </select>
        </x-field>
        <button class="btn btn-primary mb-1">Show</button>
    </form>

    @if (! $classroom || ! $subject)
        <div role="alert" class="alert">Add a class and a subject first.</div>
    @else
        <form method="POST" action="{{ route('pbd.store') }}" class="card bg-base-100 shadow-sm">
            @csrf
            <input type="hidden" name="classroom_id" value="{{ $classroom->id }}">
            <input type="hidden" name="subject_id" value="{{ $subject->id }}">
            <input type="hidden" name="period" value="{{ $period->value }}">

            <div class="card-body">
                <h2 class="card-title">
                    {{ $subject->name }}, {{ $classroom->name }}, {{ $period->value === 'mid_year' ? 'mid year' : 'end of year' }} {{ $year }}
                </h2>
                <p class="text-sm text-base-content/70">TP1 is the lowest level and TP6 the highest. Pupils with no TP picked are skipped.</p>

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
                                        <div class="join">
                                            @foreach (range(1, 6) as $tp)
                                                <input type="radio" name="tp[{{ $pupil->id }}]" value="{{ $tp }}" aria-label="{{ $tp }}"
                                                    class="join-item btn btn-sm" @checked((int) $record?->tp_level === $tp)>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" name="comment[{{ $pupil->id }}]" value="{{ $record?->comment }}" maxlength="255" class="input input-sm w-full">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-base-content/70">No pupils in this class.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-actions justify-end">
                    <button class="btn btn-primary">Save TP</button>
                </div>
            </div>
        </form>
    @endif
</x-layouts.app>
