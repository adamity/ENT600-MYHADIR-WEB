<?php

namespace App\Http\Controllers\Api;

use App\Enums\PbdPeriod;
use App\Http\Controllers\Controller;
use App\Models\Enrolment;
use App\Models\PbdRecord;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PbdRecordController extends Controller
{
    public function index(Request $request)
    {
        return PbdRecord::with(['student:id,name,student_no', 'subject:id,name'])
            ->whereHas('student', fn($query) => $query->visibleTo($request->user()))
            ->where('academic_year', $request->integer('academic_year', Setting::currentYear()))
            ->when($request->query('period'), fn($query, $period) => $query->where('period', $period))
            ->when($request->query('subject_id'), fn($query, $id) => $query->where('subject_id', $id))
            ->when($request->query('student_id'), fn($query, $id) => $query->where('student_id', $id))
            ->when($request->query('classroom_id'), fn($query, $id) => $query->whereRelation('student.enrolments', 'classroom_id', $id))
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'academic_year' => ['sometimes', 'integer', 'between:2000,2100'],
            'period' => ['required', Rule::enum(PbdPeriod::class)],
            'tp_level' => ['required', 'integer', 'between:1,6'],
            'comment' => ['nullable', 'string', 'max:255'],
        ]);
        $year = $data['academic_year'] ?? Setting::currentYear();

        abort_unless(
            $request->user()->canGrade($this->classroomOf($data['student_id'], $year), (int) $data['subject_id']),
            403,
            "You don't teach this subject to this pupil.",
        );

        // One TP per pupil, subject, year and period; saving again during the period updates it.
        $record = PbdRecord::updateOrCreate(
            [
                'student_id' => $data['student_id'],
                'subject_id' => $data['subject_id'],
                'academic_year' => $year,
                'period' => $data['period'],
            ],
            [
                'tp_level' => $data['tp_level'],
                'comment' => $data['comment'] ?? null,
                'recorded_by' => $request->user()->id,
            ],
        );

        return response()->json($record, $record->wasRecentlyCreated ? 201 : 200);
    }

    public function show(Request $request, PbdRecord $pbdRecord)
    {
        abort_unless($request->user()->canView($pbdRecord->student), 403, 'This pupil is not in one of your classes.');

        return $pbdRecord->load(['student', 'subject', 'recorder:id,name']);
    }

    public function update(Request $request, PbdRecord $pbdRecord)
    {
        abort_unless(
            $request->user()->canGrade($this->classroomOf($pbdRecord->student_id, $pbdRecord->academic_year), $pbdRecord->subject_id),
            403,
            "You don't teach this subject to this pupil.",
        );

        $data = $request->validate([
            'tp_level' => ['sometimes', 'integer', 'between:1,6'],
            'comment' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        $pbdRecord->update([...$data, 'recorded_by' => $request->user()->id]);

        return $pbdRecord;
    }

    private function classroomOf(int $studentId, int $year): ?int
    {
        return Enrolment::where('student_id', $studentId)->where('academic_year', $year)->value('classroom_id');
    }
}
