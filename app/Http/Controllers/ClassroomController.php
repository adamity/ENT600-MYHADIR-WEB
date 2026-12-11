<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Classroom;
use App\Models\Setting;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ClassroomController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->integer('year', Setting::currentYear());

        return view('classrooms.index', [
            'year' => $year,
            'years' => Classroom::distinct()->pluck('academic_year')->push(Setting::currentYear())->unique()->sortDesc(),
            'classrooms' => Classroom::with('teacher:id,name')
                ->withCount(['enrolments as pupils_count' => fn($query) => $query->whereNull('left_on')])
                ->forYear($year)
                ->get(),
        ]);
    }

    public function create()
    {
        return view('classrooms.form', [
            'classroom' => new Classroom(['academic_year' => Setting::currentYear()]),
            'teachers' => $this->teachers(),
        ]);
    }

    public function store(Request $request)
    {
        $classroom = Classroom::create($request->validate($this->rules($request->integer('academic_year'))));

        return redirect()->route('classrooms.show', $classroom)->with('status', "{$classroom->name} added.");
    }

    public function show(Classroom $classroom)
    {
        $classroom->load(['teacher', 'enrolments.student', 'teachings']);

        return view('classrooms.show', [
            'classroom' => $classroom,
            'enrolments' => $classroom->enrolments->sortBy('student.name'),
            'subjects' => Subject::orderBy('name')->get(),
            'teachers' => $this->teachers(),
            'teacherOf' => $classroom->teachings->pluck('teacher_id', 'subject_id'),
        ]);
    }

    // One teacher per subject. A subject left on "Not taught" is dropped from the class.
    public function subjects(Request $request, Classroom $classroom)
    {
        $data = $request->validate([
            'teachers' => ['array'],
            'teachers.*' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', Role::Teacher->value)],
        ]);
        $teachers = collect($data['teachers'] ?? [])->filter()->only(Subject::pluck('id')->all());

        DB::transaction(function () use ($classroom, $teachers) {
            $classroom->teachings()->whereNotIn('subject_id', $teachers->keys())->delete();

            foreach ($teachers as $subjectId => $teacherId) {
                $classroom->teachings()->updateOrCreate(['subject_id' => $subjectId], ['teacher_id' => $teacherId]);
            }
        });

        return back()->with('status', 'Subjects saved.');
    }

    public function edit(Classroom $classroom)
    {
        return view('classrooms.form', ['classroom' => $classroom, 'teachers' => $this->teachers()]);
    }

    // The year stays fixed once a class exists, because its enrolments are filed under that year.
    public function update(Request $request, Classroom $classroom)
    {
        $rules = $this->rules($classroom->academic_year, $classroom);
        unset($rules['academic_year']);

        $classroom->update($request->validate($rules));

        return redirect()->route('classrooms.show', $classroom)->with('status', 'Class saved.');
    }

    public function destroy(Classroom $classroom)
    {
        if ($classroom->enrolments()->exists()) {
            return back()->with('error', 'This class still has pupils enrolled.');
        }

        $classroom->delete();

        return redirect()->route('classrooms.index')->with('status', "{$classroom->name} deleted.");
    }

    private function teachers()
    {
        return User::where('role', Role::Teacher)->where('is_active', true)->orderBy('name')->get();
    }

    private function rules(int $year, ?Classroom $classroom = null): array
    {
        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('classrooms')->where('academic_year', $year)->ignore($classroom)],
            'grade' => ['required', 'integer', 'between:1,6'],
            'academic_year' => ['required', 'integer', 'between:2000,2100'],
            'class_teacher_id' => ['nullable', Rule::exists('users', 'id')->where('role', Role::Teacher->value)],
        ];
    }
}
