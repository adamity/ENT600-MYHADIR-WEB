<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\CalendarDay;
use App\Models\Classroom;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = today()->toDateString();
        $classes = $this->todayByClass($request, $today);

        return view('dashboard', [
            'day' => CalendarDay::find($today),
            'isSchoolDay' => CalendarDay::isSchoolDay($today),
            'lateCutoff' => Setting::lateCutoff(),
            'classes' => $classes,
            'totals' => collect(['present', 'late', 'absent', 'not_yet'])
                ->mapWithKeys(fn($status) => [$status => $classes->sum("sheet.counts.{$status}")]),
            'upcoming' => CalendarDay::where('date', '>', $today)->orderBy('date')->limit(4)->get(),
            'recent' => $request->user()->role === Role::Admin
                ? AuditLog::with(['user:id,name', 'auditable' => fn(MorphTo $morphTo) => $morphTo->morphWith([Attendance::class => ['student:id,name']])])
                ->latest('id')
                ->limit(6)
                ->get()
                : collect(),
        ]);
    }

    public function export(Request $request)
    {
        $today = today()->toDateString();

        $rows = $this->todayByClass($request, $today)->flatMap(fn(array $class) => $class['sheet']['pupils']->map(fn(array $row) => [
            $class['classroom']->name,
            $row['student']->student_no,
            $row['student']->name,
            Str::ucfirst(str_replace('_', ' ', (string) $row['status'])),
            Attendance::clock($row['checked_in_at']),
            match ($row['method']) {
                'qr' => 'QR',
                'manual' => 'Manual',
                default => '',
            },
            $row['reason'],
        ]));

        return $this->csv("attendance-{$today}.csv", ['Class', 'Student no', 'Name', 'Status', 'Arrived', 'Method', 'Reason'], $rows);
    }

    private function todayByClass(Request $request, string $today): Collection
    {
        return Classroom::with('teacher:id,name')
            ->visibleTo($request->user())
            ->forYear((int) substr($today, 0, 4))
            ->get()
            ->map(fn(Classroom $classroom) => ['classroom' => $classroom, 'sheet' => $classroom->daySheet($today)]);
    }
}
