<?php

namespace App\Http\Controllers\Api;

use App\Enums\ActivityLevel;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ActivityController extends Controller
{
    public function index()
    {
        return Activity::withCount('students')->latest('held_on')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'level' => ['required', Rule::enum(ActivityLevel::class)],
            'held_on' => ['required', 'date_format:Y-m-d'],
        ]);

        $activity = Activity::create([...$data, 'created_by' => $request->user()->id]);

        return response()->json($activity, 201);
    }

    public function show(Activity $activity)
    {
        return $activity->load(['students', 'creator:id,name']);
    }

    public function update(Request $request, Activity $activity)
    {
        $this->authorizeEdit($request, $activity);

        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'level' => ['sometimes', Rule::enum(ActivityLevel::class)],
            'held_on' => ['sometimes', 'date_format:Y-m-d'],
        ]);

        $activity->update($data);

        return $activity;
    }

    public function destroy(Request $request, Activity $activity)
    {
        $this->authorizeEdit($request, $activity);

        $activity->delete();

        return response()->noContent();
    }

    public function addStudent(Request $request, Activity $activity)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'achievement' => ['nullable', 'string', 'max:100'],
        ]);
        abort_unless($request->user()->canView(Student::find($data['student_id'])), 403, 'This pupil is not in one of your classes.');

        $activity->students()->syncWithoutDetaching([
            $data['student_id'] => ['achievement' => $data['achievement'] ?? null],
        ]);

        return $activity->load('students');
    }

    public function removeStudent(Request $request, Activity $activity, Student $student)
    {
        abort_unless($request->user()->canView($student), 403, 'This pupil is not in one of your classes.');

        $activity->students()->detach($student);

        return response()->noContent();
    }

    private function authorizeEdit(Request $request, Activity $activity): void
    {
        abort_unless($activity->editableBy($request->user()), 403, 'Only the school office or the teacher who added this activity can change it.');
    }
}
