<?php

namespace App\Http\Controllers\Api;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassroomController extends Controller
{
    public function index(Request $request)
    {
        return Classroom::with('teacher:id,name')
            ->withCount(['enrolments as students_count' => fn($query) => $query->whereNull('left_on')])
            ->visibleTo($request->user())
            ->where('academic_year', $request->integer('academic_year', Setting::currentYear()))
            ->orderBy('grade')
            ->orderBy('name')
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request));

        return response()->json(Classroom::create($data), 201);
    }

    public function show(Request $request, Classroom $classroom)
    {
        abort_unless($request->user()->canView($classroom), 403, 'This class is not one of yours.');

        return $classroom->load(['teacher:id,name', 'enrolments.student']);
    }

    public function update(Request $request, Classroom $classroom)
    {
        $data = $request->validate($this->rules($request, $classroom));

        $classroom->update($data);

        return $classroom;
    }

    public function destroy(Classroom $classroom)
    {
        abort_if($classroom->enrolments()->exists(), 422, 'This class still has pupils enrolled.');

        $classroom->delete();

        return response()->noContent();
    }

    private function rules(Request $request, ?Classroom $classroom = null): array
    {
        $required = $classroom ? 'sometimes' : 'required';
        $year = $request->input('academic_year', $classroom?->academic_year);

        return [
            'name' => [$required, 'string', 'max:50', Rule::unique('classrooms')->where('academic_year', $year)->ignore($classroom)],
            'grade' => [$required, 'integer', 'between:1,6'],
            'academic_year' => [$required, 'integer', 'between:2000,2100'],
            'class_teacher_id' => ['sometimes', 'nullable', Rule::exists('users', 'id')->where('role', Role::Teacher->value)],
        ];
    }
}
