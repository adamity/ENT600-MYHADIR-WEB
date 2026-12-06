<x-layouts.app :title="$student->exists ? 'Edit ' . $student->name : 'Add pupil'">
    <form method="POST" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}" class="card max-w-xl bg-base-100 shadow-sm">
        @csrf
        @if ($student->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            <x-field label="Student no" name="student_no">
                <input type="text" name="student_no" value="{{ old('student_no', $student->student_no) }}" required maxlength="20" placeholder="S2026-0442" class="input w-full">
            </x-field>
            <x-field label="Full name" name="name">
                <input type="text" name="name" value="{{ old('name', $student->name) }}" required class="input w-full">
            </x-field>

            @unless ($student->exists)
                <x-field label="Class" name="classroom_id" hint="You can also set this later.">
                    <select name="classroom_id" class="select w-full">
                        <option value="">No class yet</option>
                        @foreach ($classrooms as $option)
                            <option value="{{ $option->id }}" @selected((string) $option->id === old('classroom_id'))>{{ $option->name }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field label="Joined on" name="joined_on">
                    <input type="date" name="joined_on" value="{{ old('joined_on', today()->toDateString()) }}" class="input w-full">
                </x-field>
            @endunless

            <div class="card-actions mt-4 justify-end">
                <a href="{{ $student->exists ? route('students.show', $student) : route('students.index') }}" class="btn btn-ghost">Cancel</a>
                <button class="btn btn-primary">Save</button>
            </div>
        </div>
    </form>
</x-layouts.app>
