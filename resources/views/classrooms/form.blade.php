<x-layouts.app :title="$classroom->exists ? 'Edit ' . $classroom->name : 'Add class'">
    <form method="POST" action="{{ $classroom->exists ? route('classrooms.update', $classroom) : route('classrooms.store') }}" class="card max-w-xl bg-base-100 shadow-sm">
        @csrf
        @if ($classroom->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            <x-field label="Class name" name="name">
                <input type="text" name="name" value="{{ old('name', $classroom->name) }}" required maxlength="50" placeholder="4 Bestari" class="input w-full">
            </x-field>
            <div class="grid grid-cols-2 gap-3">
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

            <div class="card-actions mt-4 justify-end">
                <a href="{{ $classroom->exists ? route('classrooms.show', $classroom) : route('classrooms.index') }}" class="btn btn-ghost">Cancel</a>
                <button class="btn btn-primary">Save</button>
            </div>
        </div>
    </form>
</x-layouts.app>
