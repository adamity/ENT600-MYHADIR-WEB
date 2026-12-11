<?php

namespace App\Http\Controllers;

use App\Enums\Relationship;
use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\Classroom;
use App\Models\PbdRecord;
use App\Models\Setting;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        return view('students.index', [
            'students' => Student::with('currentEnrolment.classroom:id,name')
                ->withCount('guardians')
                ->when($request->query('q'), fn($query, $term) => $query->where(fn($query) => $query
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('student_no', 'like', "%{$term}%")))
                ->when($request->query('classroom_id'), fn($query, $id) => $query->whereRelation('enrolments', 'classroom_id', $id))
                ->orderBy('name')
                ->paginate(50)
                ->withQueryString(),
            'classrooms' => Classroom::forYear(Setting::currentYear())->get(),
        ]);
    }

    public function create()
    {
        return view('students.form', [
            'student' => new Student,
            'classrooms' => Classroom::forYear(Setting::currentYear())->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_no' => ['required', 'string', 'max:20', 'unique:students'],
            'name' => ['required', 'string', 'max:255'],
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
            'joined_on' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $student = Student::create(Arr::only($data, ['student_no', 'name']));

        if (isset($data['classroom_id'])) {
            $student->enrolments()->create([
                'classroom_id' => $data['classroom_id'],
                'academic_year' => Classroom::find($data['classroom_id'])->academic_year,
                'joined_on' => $data['joined_on'] ?? today()->toDateString(),
            ]);
        }

        return redirect()->route('students.show', $student)->with('status', "{$student->name} added. Print their QR card from this page.");
    }

    public function show(Student $student)
    {
        $year = Setting::currentYear();
        $student->load(['enrolments' => fn($query) => $query->with('classroom')->orderByDesc('academic_year'), 'guardians']);

        return view('students.show', [
            'student' => $student,
            'year' => $year,
            'current' => $student->enrolments->firstWhere('academic_year', $year),
            'classrooms' => Classroom::forYear($year)->get(),
            'parents' => User::where('role', Role::Parent)->where('is_active', true)->orderBy('name')->get(['name', 'email']),
            'attendances' => $student->attendances()->latest('date')->limit(10)->get(),
            'pbd' => $student->pbdRecords()->with('subject')->where('academic_year', $year)->get()
                ->groupBy('subject.name')
                ->map(fn($records) => $records->mapWithKeys(fn(PbdRecord $record) => [$record->period->value => $record->tp_level]))
                ->sortKeys(),
            'activities' => $student->activities()->latest('held_on')->get(),
        ]);
    }

    public function edit(Student $student)
    {
        return view('students.form', ['student' => $student, 'classrooms' => collect()]);
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->validate([
            'student_no' => ['required', 'string', 'max:20', Rule::unique('students')->ignore($student)],
            'name' => ['required', 'string', 'max:255'],
        ]));

        return redirect()->route('students.show', $student)->with('status', 'Pupil details saved.');
    }

    // The active class is this year's enrolment: a class change mid-year updates it, a new year adds one.
    public function enrol(Request $request, Student $student)
    {
        $year = Setting::currentYear();
        $data = $request->validate([
            'classroom_id' => ['required', Rule::exists('classrooms', 'id')->where('academic_year', $year)],
            'joined_on' => ['required', 'date_format:Y-m-d'],
            'left_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:joined_on'],
        ]);

        $student->enrolments()->updateOrCreate(['academic_year' => $year], $data);

        return back()->with('status', 'Class saved.');
    }

    // Lost card: the new token makes the old printed card stop working.
    public function reissueQr(Student $student)
    {
        $old = $student->qr_token;
        $student->update(['qr_token' => Student::newQrToken()]);
        AuditLog::record('student.qr_reissue', $student, ['old' => $old, 'new' => $student->qr_token]);

        return back()->with('status', 'New card issued. The old card no longer works, so print the new one.');
    }

    public function addGuardian(Request $request, Student $student)
    {
        $data = $request->validate([
            'email' => ['required', Rule::exists('users', 'email')->where('role', Role::Parent->value)->where('is_active', true)],
            'relationship' => ['required', Rule::enum(Relationship::class)],
        ], ['email.exists' => 'Pick a parent from the list. A new parent needs an account first.'], ['email' => 'parent']);

        $parent = User::where('email', $data['email'])->firstOrFail();
        $student->guardians()->syncWithoutDetaching([$parent->id => ['relationship' => $data['relationship']]]);

        return back()->with('status', "{$parent->name} linked. They can now see this pupil in the app.");
    }

    public function removeGuardian(Student $student, User $user)
    {
        $student->guardians()->detach($user);

        return back()->with('status', "{$user->name} unlinked.");
    }
}
