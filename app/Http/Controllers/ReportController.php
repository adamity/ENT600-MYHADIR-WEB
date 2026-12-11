<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\CalendarDay;
use App\Models\Classroom;
use App\Models\Enrolment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        return view('reports.index', $this->monthly($request));
    }

    public function export(Request $request)
    {
        $report = $this->monthly($request);
        abort_unless($report['classroom'], 404);

        return $this->csv(
            'attendance-' . Str::slug($report['classroom']->name) . "-{$report['month']}.csv",
            ['Student no', 'Name', 'School days', 'Present', 'Late', 'Absent', 'Attendance %'],
            $report['rows']->map(fn(array $row) => [
                $row['student']->student_no,
                $row['student']->name,
                $row['days'],
                $row['present'],
                $row['late'],
                $row['absent'],
                $row['rate'],
            ]),
        );
    }

    // Each school day the pupil was enrolled counts once: their row if there is one, else absent once the day is over.
    private function monthly(Request $request): array
    {
        $data = $request->validate([
            'classroom_id' => ['nullable', 'integer'],
            'month' => ['nullable', 'date_format:Y-m'],
        ]);
        $month = $data['month'] ?? now()->format('Y-m');
        $from = "{$month}-01";
        $to = min(Carbon::parse($from)->endOfMonth()->toDateString(), today()->toDateString());

        $classrooms = Classroom::visibleTo($request->user())->forYear((int) substr($month, 0, 4))->get();
        $classroom = $this->pickClassroom($classrooms, $data['classroom_id'] ?? null);
        $schoolDays = $from <= $to ? collect(CalendarDay::schoolDayMap($from, $to))->filter()->keys() : collect();
        $rows = collect();

        if ($classroom) {
            $enrolments = $classroom->enrolments()
                ->with('student')
                ->where('joined_on', '<=', $to)
                ->where(fn($query) => $query->whereNull('left_on')->orWhere('left_on', '>=', $from))
                ->get();
            $records = Attendance::whereBetween('date', [$from, $to])
                ->whereIn('student_id', $enrolments->pluck('student_id'))
                ->get()
                ->groupBy('student_id');

            $rows = $enrolments->map(function (Enrolment $enrolment) use ($schoolDays, $records) {
                $byDate = ($records[$enrolment->student_id] ?? collect())->keyBy('date');
                $counts = $schoolDays
                    ->filter(fn(string $date) => $enrolment->isActiveOn($date))
                    ->map(fn(string $date) => $byDate->get($date)?->status->value ?? Attendance::missingStatus($date))
                    ->countBy();
                $attended = ($counts['present'] ?? 0) + ($counts['late'] ?? 0);
                $days = $attended + ($counts['absent'] ?? 0);

                return [
                    'student' => $enrolment->student,
                    'days' => $days,
                    'present' => $counts['present'] ?? 0,
                    'late' => $counts['late'] ?? 0,
                    'absent' => $counts['absent'] ?? 0,
                    'rate' => $days ? (int) round($attended / $days * 100) : null,
                ];
            })->sortBy('student.name')->values();
        }

        return compact('classrooms', 'classroom', 'month', 'schoolDays', 'rows');
    }
}
