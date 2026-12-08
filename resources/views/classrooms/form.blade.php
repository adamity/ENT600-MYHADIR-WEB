<x-layouts.app :title="$classroom->exists ? 'Edit class' : 'Add class'"
    :crumbs="$classroom->exists ? ['Classes' => route('classrooms.index'), $classroom->name => route('classrooms.show', $classroom)] : ['Classes' => route('classrooms.index')]">
    @unless ($classroom->exists)
        <x-slot:description>A class is one group of pupils in one school year. Next year's 5 Bestari is a new class.</x-slot:description>
    @endunless

    <x-panel as="form" method="POST" action="{{ $classroom->exists ? route('classrooms.update', $classroom) : route('classrooms.store') }}" class="max-w-2xl">
        @csrf
        @if ($classroom->exists)
            @method('PUT')
        @endif

        <div class="px-4 pt-2 pb-4">
            <x-field label="Class name" name="name">
                <input type="text" name="name" value="{{ old('name', $classroom->name) }}" required maxlength="50" placeholder="4 Bestari" class="input w-full">
            </x-field>
            <div class="grid gap-x-4 sm:grid-cols-2">
                <x-field label="Year (Tahun)" name="grade">
                    <select name="grade" class="select w-full">
                        @foreach (range(1, 6) as $grade)
                            <option value="{{ $grade }}" @selected((int) old('grade', $classroom->grade) === $grade)>Tahun {{ $grade }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field label="School year" name="academic_year" :hint="$classroom->exists ? 'Fixed once the class exists.' : null">
                    <input type="number" name="academic_year" value="{{ old('academic_year', $classroom->academic_year) }}" required min="2000" max="2100" class="input w-full" @disabled($classroom->exists)>
                </x-field>
            </div>
            <x-field label="Class teacher" name="class_teacher_id">
                <select name="class_teacher_id" class="select w-full">
                    <option value="">None yet</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected((int) old('class_teacher_id', $classroom->class_teacher_id) === $teacher->id)>{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </x-field>
        </div>

        <x-slot:footer>
            <a href="{{ $classroom->exists ? route('classrooms.show', $classroom) : route('classrooms.index') }}" class="btn btn-ghost">Cancel</a>
            <button class="btn btn-primary">Save</button>
        </x-slot:footer>
    </x-panel>
</x-layouts.app>
