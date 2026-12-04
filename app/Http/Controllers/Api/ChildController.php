<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\CalendarDay;
use App\Models\Enrolment;
use App\Models\PbdRecord;
use App\Models\Setting;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ChildController extends Controller
{
    public function index(Request $request)
    {
        $today = today()->toDateString();
        $missing = CalendarDay::isSchoolDay($today) ? Attendance::missingStatus($today) : null;

        return $request->user()->children()
            ->with(['currentEnrolment.classroom:id,name', 'attendances' => fn($query) => $query->where('date', $today)])
            ->orderBy('name')
            ->get()
            ->map(fn(Student $student) => [
                'id' => $student->id,
                'name' => $student->name,
                'student_no' => $student->student_no,
                'classroom' => $student->currentEnrolment?->classroom?->name,
                'relationship' => $student->pivot->relationship,
                'today' => Attendance::dayEntry(
                    $student->attendances->first(),
                    $student->currentEnrolment?->isActiveOn($today) ? $missing : null,
                ),
            ]);
    }

    public function attendance(Request $request, Student $student)
    {
        $this->authorizeChild($request, $student);

        $month = $request->validate(['month' => ['nullable', 'date_format:Y-m']])['month'] ?? now()->format('Y-m');
        $from = "{$month}-01";
        $to = min(Carbon::parse($from)->endOfMonth()->toDateString(), today()->toDateString());

        $records = $student->attendances()->whereBetween('date', [$from, $to])->get()->keyBy('date');
        $schoolDays = $from <= $to ? CalendarDay::schoolDayMap($from, $to) : [];

        $days = [];
        foreach ($schoolDays as $date => $isSchoolDay) {
            $enrolled = $student->enrolments->contains(fn(Enrolment $enrolment) => $enrolment->isActiveOn($date));
            $entry = Attendance::dayEntry(
                $records->get($date),
                $isSchoolDay && $enrolled ? Attendance::missingStatus($date) : null,
            );

            if ($entry['status']) {
                $days[] = ['date' => $date, ...$entry];
            }
        }

        $counts = collect($days)->countBy('status');

        return [
            'month' => $month,
            'counts' => [
                'present' => $counts['present'] ?? 0,
                'late' => $counts['late'] ?? 0,
                'absent' => $counts['absent'] ?? 0,
            ],
            'days' => array_reverse($days),
        ];
    }

    public function pbd(Request $request, Student $student)
    {
        $this->authorizeChild($request, $student);

        return $student->pbdRecords()
            ->with('subject:id,name')
            ->where('academic_year', $request->integer('academic_year', Setting::currentYear()))
            ->get()
            ->groupBy(fn(PbdRecord $record) => $record->period->value);
    }

    public function activities(Request $request, Student $student)
    {
        $this->authorizeChild($request, $student);

        return $student->activities()->latest('held_on')->get();
    }

    private function authorizeChild(Request $request, Student $student): void
    {
        abort_unless($request->user()->canView($student), 403, 'You can only see your own children.');
    }
}
