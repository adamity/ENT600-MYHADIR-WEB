<?php

namespace App\Http\Controllers;

use App\Enums\AttendanceMethod;
use App\Enums\AttendanceStatus;
use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'classroom_id' => ['nullable', 'integer'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $date = $data['date'] ?? today()->toDateString();

        $classrooms = Classroom::visibleTo($request->user())->forYear((int) substr($date, 0, 4))->get();
        $classroom = $this->pickClassroom($classrooms, $data['classroom_id'] ?? null);

        return view('attendance.index', [
            'date' => $date,
            'classrooms' => $classrooms,
            'classroom' => $classroom,
            'sheet' => $classroom?->daySheet($date),
        ]);
    }

    // Manual "Mark": present still becomes late after the cutoff.
    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'status' => ['required', Rule::in([AttendanceStatus::Present->value, AttendanceStatus::Absent->value])],
            'checked_in_at' => [
                'nullable',
                'date_format:H:i',
                Rule::requiredIf($request->input('status') === AttendanceStatus::Present->value && $request->input('date') !== today()->toDateString()),
            ],
            'reason' => ['required', 'string', 'max:255'],
        ], ['checked_in_at.required' => 'Give the arrival time for a past day.']);

        $student = Student::find($data['student_id']);
        abort_unless($request->user()->canView($student), 403, 'This pupil is not in one of your classes.');
        $time = null;

        if ($data['status'] === AttendanceStatus::Present->value) {
            $time = isset($data['checked_in_at']) ? $data['checked_in_at'] . ':00' : now()->format('H:i:s');
        }

        try {
            $attendance = Attendance::create([
                'student_id' => $student->id,
                'date' => $data['date'],
                'status' => $time ? Attendance::statusAt($time) : AttendanceStatus::Absent,
                'checked_in_at' => $time,
                'method' => AttendanceMethod::Manual,
                'reason' => $data['reason'],
                'recorded_by' => $request->user()->id,
            ]);
        } catch (UniqueConstraintViolationException) {
            return back()->with('error', "{$student->name} already has attendance for that day.");
        }

        AuditLog::record('attendance.manual', $attendance, $attendance->only('status', 'checked_in_at', 'reason'));

        return back()->with('status', "{$student->name}: " . ucfirst($attendance->status->value) . '.');
    }

    public function update(Request $request, Attendance $attendance)
    {
        abort_unless($request->user()->canView($attendance->student), 403, 'This pupil is not in one of your classes.');

        $data = $request->validate([
            'status' => ['required', Rule::enum(AttendanceStatus::class)],
            'checked_in_at' => [
                'nullable',
                'date_format:H:i',
                Rule::requiredIf($request->input('status') !== AttendanceStatus::Absent->value && ! $attendance->checked_in_at),
            ],
            'reason' => ['required', 'string', 'max:255'],
        ], ['checked_in_at.required' => 'Give the arrival time.']);

        $absent = $data['status'] === AttendanceStatus::Absent->value;
        $old = $attendance->only('status', 'checked_in_at', 'reason');

        $attendance->update([
            'status' => $data['status'],
            // The time field has no seconds, so an untouched time keeps the original.
            'checked_in_at' => match (true) {
                $absent => null,
                isset($data['checked_in_at']) && $data['checked_in_at'] !== substr((string) $attendance->checked_in_at, 0, 5) => $data['checked_in_at'] . ':00',
                default => $attendance->checked_in_at,
            },
            'reason' => $data['reason'],
        ]);

        AuditLog::record('attendance.update', $attendance, [
            'old' => $old,
            'new' => $attendance->only('status', 'checked_in_at', 'reason'),
        ]);

        return back()->with('status', "Attendance for {$attendance->student->name} updated.");
    }
}
