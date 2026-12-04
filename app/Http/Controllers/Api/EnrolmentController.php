<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Enrolment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrolmentController extends Controller
{
    public function index(Request $request)
    {
        return Enrolment::with(['student', 'classroom:id,name'])
            ->when($request->query('classroom_id'), fn($query, $id) => $query->where('classroom_id', $id))
            ->when($request->query('student_id'), fn($query, $id) => $query->where('student_id', $id))
            ->when($request->query('academic_year'), fn($query, $year) => $query->where('academic_year', $year))
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'joined_on' => ['required', 'date_format:Y-m-d'],
            'left_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:joined_on'],
        ]);

        $data['academic_year'] = Classroom::find($data['classroom_id'])->academic_year;

        abort_if(
            Enrolment::where('student_id', $data['student_id'])->where('academic_year', $data['academic_year'])->exists(),
            422,
            'This pupil already has a class that year. Change the class on that enrolment instead.',
        );

        return response()->json(Enrolment::create($data), 201);
    }

    public function show(Enrolment $enrolment)
    {
        return $enrolment->load(['student', 'classroom:id,name']);
    }

    public function update(Request $request, Enrolment $enrolment)
    {
        $data = $request->validate([
            'classroom_id' => ['sometimes', Rule::exists('classrooms', 'id')->where('academic_year', $enrolment->academic_year)],
            'joined_on' => ['sometimes', 'date_format:Y-m-d'],
            'left_on' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
        ]);

        $enrolment->update($data);

        return $enrolment->load('classroom:id,name');
    }
}
