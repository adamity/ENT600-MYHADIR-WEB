<?php

namespace App\Http\Controllers\Api;

use App\Enums\AttendanceMethod;
use App\Enums\AttendanceStatus;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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
            ->whereHas('student', fn($query) => $query->visibleTo($request->user()))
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

        $enrolment = $student->enrolments()->activeOn($today)->with('classroom:id,name')->first();

        if (! $enrolment) {
            return response()->json(['message' => "{$student->name} is not enrolled in a class today."], 422);
        }

        if (! $request->user()->canView($student)) {
            return response()->json(['message' => "{$student->name} is in {$enrolment->classroom->name}, not one of your classes."], 403);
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

        $student = Student::find($data['student_id']);
        abort_unless($request->user()->canView($student), 403, 'This pupil is not in one of your classes.');

        $date = $data['date'] ?? today()->toDateString();
        $time = null;

        if ($data['status'] === AttendanceStatus::Present->value) {
            $time = isset($data['checked_in_at']) ? $data['checked_in_at'] . ':00' : null;
            $time ??= $date === today()->toDateString() ? now()->format('H:i:s') : null;

            abort_unless($time, 422, 'Give the arrival time for a past day.');
        }

        return $this->record($request, $student, $date, [
            'status' => $time ? Attendance::statusAt($time) : AttendanceStatus::Absent,
            'checked_in_at' => $time,
            'method' => AttendanceMethod::Manual,
            'reason' => $data['reason'],
        ]);
    }

    public function show(Request $request, Attendance $attendance)
    {
        abort_unless($request->user()->canView($attendance->student), 403, 'This pupil is not in one of your classes.');

        return $attendance->load(['student', 'recorder:id,name']);
    }

    public function update(Request $request, Attendance $attendance)
    {
        abort_unless($request->user()->canView($attendance->student), 403, 'This pupil is not in one of your classes.');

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

    public function classroom(Request $request, Classroom $classroom)
    {
        abort_unless($request->user()->canView($classroom), 403, 'This class is not one of yours.');

        $date = $request->validate(['date' => ['nullable', 'date_format:Y-m-d']])['date'] ?? today()->toDateString();

        return $classroom->daySheet($date);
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
                    ? "{$student->name} was already recorded at " . Attendance::clock($existing->checked_in_at) . '.'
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
                ? "{$student->name}: {$label}, " . Attendance::clock($attendance->checked_in_at)
                : "{$student->name}: {$label} ({$attendance->reason})",
            'attendance' => $attendance->setRelation('student', $student),
        ], 201);
    }
}
