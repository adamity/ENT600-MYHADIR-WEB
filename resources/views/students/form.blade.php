<x-layouts.app :title="$student->exists ? 'Edit pupil' : 'Add pupil'"
    :crumbs="$student->exists ? ['Students' => route('students.index'), $student->name => route('students.show', $student)] : ['Students' => route('students.index')]">
    <x-slot:description>
        {{ $student->exists ? 'Change the student no or name. The class is set on the pupil page.' : 'A QR card code is made for the pupil when you save.' }}
    </x-slot:description>

    <x-panel as="form" method="POST" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}" class="max-w-2xl">
        @csrf
        @if ($student->exists)
            @method('PUT')
        @endif

        <div class="px-4 pt-2 pb-4">
            <div class="grid gap-x-4 sm:grid-cols-[12rem_1fr]">
                <x-field label="Student no" name="student_no">
                    <input type="text" name="student_no" value="{{ old('student_no', $student->student_no) }}" required maxlength="20" placeholder="S2026-0442" class="input w-full">
                </x-field>
                <x-field label="Full name" name="name">
                    <input type="text" name="name" value="{{ old('name', $student->name) }}" required class="input w-full">
                </x-field>
            </div>

            @unless ($student->exists)
                <div class="grid gap-x-4 sm:grid-cols-2">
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
                </div>
            @endunless
        </div>

        <x-slot:footer>
            <a href="{{ $student->exists ? route('students.show', $student) : route('students.index') }}" class="btn btn-ghost">Cancel</a>
            <button class="btn btn-primary">Save</button>
        </x-slot:footer>
    </x-panel>
</x-layouts.app>
