<?php

namespace App\Http\Controllers\Api;

use App\Enums\AttendanceMethod;
use App\Enums\AttendanceStatus;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\CalendarDay;
use App\Models\Classroom;
use App\Models\Setting;
use App\Models\Student;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'student_id' => ['nullable', 'integer'],
            'classroom_id' => ['nullable', 'integer'],
        ]);

        return Attendance::with('student:id,name,student_no')
            ->when($request->query('date'), fn($query, $date) => $query->where('date', $date))
            ->when($request->query('student_id'), fn($query, $id) => $query->where('student_id', $id))
            ->when($request->query('classroom_id'), fn($query, $id) => $query->whereRelation('student.enrolments', 'classroom_id', $id))
            ->latest('date')
            ->limit(500)
            ->get();
    }

    public function scan(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'max:100'],
        ]);

        // Printed cards encode "SSMS:<token>"; a bare token works too.
        $token = Str::upper(trim(Str::afterLast($data['token'], ':')));
        $student = Student::where('qr_token', $token)->first();

        if (! $student) {
            return response()->json(['message' => 'Card not recognised. It may have been replaced.'], 404);
        }

        $today = today()->toDateString();

        if (! $student->enrolments()->activeOn($today)->exists()) {
            return response()->json(['message' => "{$student->name} is not enrolled in a class today."], 422);
        }

        $time = now()->format('H:i:s');

        return $this->record($request, $student, $today, [
            'status' => Attendance::statusAt($time),
            'checked_in_at' => $time,
            'method' => AttendanceMethod::Qr,
        ]);
    }

    // Manual "Mark": the teacher picks present or absent; present still becomes late after the cutoff.
    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'date' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'status' => ['required', Rule::in([AttendanceStatus::Present->value, AttendanceStatus::Absent->value])],
            'checked_in_at' => ['nullable', 'date_format:H:i'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $date = $data['date'] ?? today()->toDateString();
        $time = null;

        if ($data['status'] === AttendanceStatus::Present->value) {
            $time = isset($data['checked_in_at']) ? $data['checked_in_at'] . ':00' : null;
            $time ??= $date === today()->toDateString() ? now()->format('H:i:s') : null;

            abort_unless($time, 422, 'Give the arrival time for a past day.');
        }

        return $this->record($request, Student::find($data['student_id']), $date, [
            'status' => $time ? Attendance::statusAt($time) : AttendanceStatus::Absent,
            'checked_in_at' => $time,
            'method' => AttendanceMethod::Manual,
            'reason' => $data['reason'],
        ]);
    }

    public function show(Attendance $attendance)
    {
        return $attendance->load(['student', 'recorder:id,name']);
    }

    public function update(Request $request, Attendance $attendance)
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(AttendanceStatus::class)],
            'checked_in_at' => ['nullable', 'date_format:H:i'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $absent = $data['status'] === AttendanceStatus::Absent->value;
        $time = match (true) {
            $absent => null,
            isset($data['checked_in_at']) => $data['checked_in_at'] . ':00',
            default => $attendance->checked_in_at,
        };

        abort_if(! $absent && ! $time, 422, 'Give the arrival time.');

        $old = $attendance->only('status', 'checked_in_at', 'reason');

        $attendance->update([
            'status' => $data['status'],
            'checked_in_at' => $time,
            'reason' => $data['reason'],
        ]);

        AuditLog::record('attendance.update', $attendance, [
            'old' => $old,
            'new' => $attendance->only('status', 'checked_in_at', 'reason'),
        ]);

        return $attendance;
    }

    // One class on one day, as the teacher's screen shows it: Present, Late, Absent, Not yet.
    public function classroom(Request $request, Classroom $classroom)
    {
        $date = $request->validate(['date' => ['nullable', 'date_format:Y-m-d']])['date'] ?? today()->toDateString();

        $enrolments = $classroom->enrolments()->activeOn($date)->with('student:id,name,student_no')->get();
        $records = Attendance::where('date', $date)
            ->whereIn('student_id', $enrolments->pluck('student_id'))
            ->get()
            ->keyBy('student_id');

        $isSchoolDay = CalendarDay::isSchoolDay($date);
        $missing = $isSchoolDay ? Attendance::missingStatus($date) : null;

        $pupils = $enrolments
            ->map(fn($enrolment) => [
                'student' => $enrolment->student,
                ...Attendance::dayEntry($records->get($enrolment->student_id), $missing),
            ])
            ->sortBy('student.name')
            ->values();

        $counts = $pupils->countBy('status');

        return [
            'date' => $date,
            'is_school_day' => $isSchoolDay,
            'late_cutoff' => Setting::lateCutoff(),
            'counts' => [
                'present' => $counts['present'] ?? 0,
                'late' => $counts['late'] ?? 0,
                'absent' => $counts['absent'] ?? 0,
                'not_yet' => $counts['not_yet'] ?? 0,
            ],
            'pupils' => $pupils,
        ];
    }

    // The unique (student_id, date) index is what blocks a second scan; this turns it into a clear 409.
    private function record(Request $request, Student $student, string $date, array $values): JsonResponse
    {
        try {
            $attendance = Attendance::create([
                ...$values,
                'student_id' => $student->id,
                'date' => $date,
                'recorded_by' => $request->user()->id,
            ]);
        } catch (UniqueConstraintViolationException) {
            $existing = Attendance::where('student_id', $student->id)->where('date', $date)->first();

            return response()->json([
                'message' => $existing->checked_in_at
                    ? "{$student->name} was already recorded at {$this->clock($existing->checked_in_at)}."
                    : "{$student->name} is already marked absent.",
                'attendance' => $existing,
            ], 409);
        }

        if ($attendance->method === AttendanceMethod::Manual) {
            AuditLog::record('attendance.manual', $attendance, $attendance->only('status', 'checked_in_at', 'reason'));
        }

        $label = ucfirst($attendance->status->value);

        return response()->json([
            'message' => $attendance->checked_in_at
                ? "{$student->name}: {$label}, {$this->clock($attendance->checked_in_at)}"
                : "{$student->name}: {$label} ({$attendance->reason})",
            'attendance' => $attendance->setRelation('student', $student),
        ], 201);
    }

    private function clock(string $time): string
    {
        return Carbon::parse($time)->format('g:i A');
    }
}
