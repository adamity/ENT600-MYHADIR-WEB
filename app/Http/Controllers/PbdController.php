<?php

namespace App\Http\Controllers;

use App\Enums\PbdPeriod;
use App\Enums\Role;
use App\Models\Classroom;
use App\Models\Enrolment;
use App\Models\PbdRecord;
use App\Models\Setting;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class PbdController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'classroom_id' => ['nullable', 'integer'],
            'subject_id' => ['nullable', 'integer'],
            'period' => ['nullable', Rule::enum(PbdPeriod::class)],
        ]);
        $year = Setting::currentYear();
        $user = $request->user();
        $isTeacher = $user->role !== Role::Admin;

        // A teacher gives TP only for the subjects they teach, in the classes they teach them.
        $classrooms = Classroom::forYear($year)
            ->when($isTeacher, fn($query) => $query->whereRelation('teachings', 'teacher_id', $user->id))
            ->get();
        $classroom = $this->pickClassroom($classrooms, $data['classroom_id'] ?? null);
        $subjects = Subject::orderBy('name')
            ->when($isTeacher, fn($query) => $query->whereHas('teachings', fn($query) => $query
                ->where('teacher_id', $user->id)
                ->where('classroom_id', $classroom?->id)))
            ->get();
        $subject = $subjects->firstWhere('id', (int) ($data['subject_id'] ?? 0)) ?? $subjects->first();
        // PBD is reported mid-year and at the end of the year.
        $period = PbdPeriod::tryFrom($data['period'] ?? '') ?? (now()->month >= 7 ? PbdPeriod::EndYear : PbdPeriod::MidYear);

        $pupils = $classroom
            ? $classroom->enrolments()->whereNull('left_on')->with('student')->get()->pluck('student')->sortBy('name')->values()
            : collect();
        $records = $subject
            ? PbdRecord::where('subject_id', $subject->id)
            ->where('academic_year', $year)
            ->where('period', $period->value)
            ->whereIn('student_id', $pupils->pluck('id'))
            ->get()
            ->keyBy('student_id')
            : collect();

        return view('pbd.index', compact('year', 'classrooms', 'classroom', 'subjects', 'subject', 'period', 'pupils', 'records'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'period' => ['required', Rule::enum(PbdPeriod::class)],
            'tp' => ['array'],
            'tp.*' => ['integer', 'between:1,6'],
            'comment' => ['array'],
            'comment.*' => ['nullable', 'string', 'max:255'],
        ]);

        abort_unless($request->user()->canGrade((int) $data['classroom_id'], (int) $data['subject_id']), 403, "You don't teach this subject in this class.");

        $levels = Arr::only($data['tp'] ?? [], Enrolment::where('classroom_id', $data['classroom_id'])->pluck('student_id')->all());

        // One TP per pupil, subject, year and period; saving again during the period updates it.
        foreach ($levels as $studentId => $tp) {
            PbdRecord::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'subject_id' => $data['subject_id'],
                    'academic_year' => Setting::currentYear(),
                    'period' => $data['period'],
                ],
                [
                    'tp_level' => $tp,
                    'comment' => $data['comment'][$studentId] ?? null,
                    'recorded_by' => $request->user()->id,
                ],
            );
        }

        return back()->with('status', 'TP saved for ' . count($levels) . ' pupils.');
    }
}
