<?php

namespace App\Http\Controllers\Api;

use App\Enums\Relationship;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        return Student::with('currentEnrolment.classroom:id,name')
            ->visibleTo($request->user())
            ->when($request->query('q'), fn($query, $term) => $query->where(fn($query) => $query
                ->where('name', 'like', "%{$term}%")
                ->orWhere('student_no', 'like', "%{$term}%")))
            ->when($request->query('classroom_id'), fn($query, $id) => $query->whereRelation('enrolments', 'classroom_id', $id))
            ->orderBy('name')
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_no' => ['required', 'string', 'max:20', 'unique:students'],
            'name' => ['required', 'string', 'max:255'],
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
            'joined_on' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $student = Student::create($data);

        if (isset($data['classroom_id'])) {
            $classroom = Classroom::find($data['classroom_id']);

            $student->enrolments()->create([
                'classroom_id' => $classroom->id,
                'academic_year' => $classroom->academic_year,
                'joined_on' => $data['joined_on'] ?? today()->toDateString(),
            ]);
        }

        return response()->json($student->load('enrolments.classroom:id,name'), 201);
    }

    public function show(Request $request, Student $student)
    {
        abort_unless($request->user()->canView($student), 403, 'This pupil is not in one of your classes.');

        return $student->load(['enrolments.classroom:id,name', 'guardians']);
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'student_no' => ['sometimes', 'string', 'max:20', Rule::unique('students')->ignore($student)],
            'name' => ['sometimes', 'string', 'max:255'],
        ]);

        $student->update($data);

        return $student;
    }

    // Lost card: the new token makes the old printed card stop working.
    public function reissueQr(Student $student)
    {
        $old = $student->qr_token;

        $student->update(['qr_token' => Student::newQrToken()]);

        AuditLog::record('student.qr_reissue', $student, ['old' => $old, 'new' => $student->qr_token]);

        return $student;
    }

    public function addGuardian(Request $request, Student $student)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'relationship' => ['required', Rule::enum(Relationship::class)],
        ]);

        $student->guardians()->syncWithoutDetaching([
            $data['user_id'] => ['relationship' => $data['relationship']],
        ]);

        return $student->load('guardians');
    }

    public function removeGuardian(Student $student, User $user)
    {
        $student->guardians()->detach($user);

        return response()->noContent();
    }
}
