<?php

namespace App\Http\Controllers;

use App\Enums\ActivityLevel;
use App\Models\Activity;
use App\Models\Classroom;
use App\Models\Enrolment;
use App\Models\Setting;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ActivityController extends Controller
{
    public function index()
    {
        return view('activities.index', ['activities' => Activity::withCount('students')->latest('held_on')->get()]);
    }

    public function create()
    {
        return view('activities.form', ['activity' => new Activity(['held_on' => today()->toDateString()])]);
    }

    public function store(Request $request)
    {
        $activity = Activity::create([...$this->validated($request), 'created_by' => $request->user()->id]);

        return redirect()->route('activities.show', $activity)->with('status', 'Activity added. Now add the pupils who took part.');
    }

    // Everyone sees who took part; a teacher adds, edits and removes only the pupils in their own classes.
    public function show(Request $request, Activity $activity)
    {
        $activity->load(['creator', 'students.currentEnrolment.classroom']);

        return view('activities.show', [
            'activity' => $activity,
            'participants' => $activity->students->sortBy('name'),
            'mine' => Student::visibleTo($request->user())->whereKey($activity->students->modelKeys())->pluck('id'),
            'pupils' => Enrolment::with(['student', 'classroom'])
                ->where('academic_year', Setting::currentYear())
                ->whereIn('classroom_id', Classroom::visibleTo($request->user())->select('id'))
                ->whereNull('left_on')
                ->get()
                ->sortBy('student.name')
                ->groupBy('classroom.name')
                ->sortKeys(),
        ]);
    }

    public function edit(Request $request, Activity $activity)
    {
        $this->authorizeEdit($request, $activity);

        return view('activities.form', ['activity' => $activity]);
    }

    public function update(Request $request, Activity $activity)
    {
        $this->authorizeEdit($request, $activity);

        $activity->update($this->validated($request));

        return redirect()->route('activities.show', $activity)->with('status', 'Activity saved.');
    }

    public function destroy(Request $request, Activity $activity)
    {
        $this->authorizeEdit($request, $activity);

        $activity->delete();

        return redirect()->route('activities.index')->with('status', "{$activity->title} deleted.");
    }

    // Adding a pupil who is already listed updates their achievement.
    public function addStudent(Request $request, Activity $activity)
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'achievement' => ['nullable', 'string', 'max:100'],
        ]);
        $student = Student::find($data['student_id']);
        abort_unless($request->user()->canView($student), 403, 'This pupil is not in one of your classes.');

        $activity->students()->syncWithoutDetaching([$student->id => ['achievement' => $data['achievement'] ?? null]]);

        return back()->with('status', "{$student->name} saved.");
    }

    public function removeStudent(Request $request, Activity $activity, Student $student)
    {
        abort_unless($request->user()->canView($student), 403, 'This pupil is not in one of your classes.');

        $activity->students()->detach($student);

        return back()->with('status', "{$student->name} removed.");
    }

    private function authorizeEdit(Request $request, Activity $activity): void
    {
        abort_unless($activity->editableBy($request->user()), 403, 'Only the school office or the teacher who added this activity can change it.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'level' => ['required', Rule::enum(ActivityLevel::class)],
            'held_on' => ['required', 'date_format:Y-m-d'],
        ]);
    }
}
