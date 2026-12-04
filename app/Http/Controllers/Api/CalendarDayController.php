<?php

namespace App\Http\Controllers\Api;

use App\Enums\CalendarSource;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CalendarDay;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CalendarDayController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->validate(['month' => ['nullable', 'date_format:Y-m']])['month'] ?? now()->format('Y-m');
        $from = "{$month}-01";
        $to = Carbon::parse($from)->endOfMonth()->toDateString();

        $rows = CalendarDay::whereBetween('date', [$from, $to])->get()->keyBy('date');

        return collect(CalendarDay::schoolDayMap($from, $to))
            ->map(fn(bool $isSchoolDay, string $date) => [
                'date' => $date,
                'is_school_day' => $isSchoolDay,
                'label' => $rows->get($date)?->label,
                'source' => $rows->get($date)?->source,
            ])
            ->values();
    }

    public function update(Request $request, string $date)
    {
        validator(['date' => $date], ['date' => ['date_format:Y-m-d']])->validate();

        $data = $request->validate([
            'is_school_day' => ['required', 'boolean'],
            'label' => ['nullable', 'string', 'max:100'],
        ]);

        $day = CalendarDay::firstOrNew(['date' => $date]);
        $old = $day->exists
            ? $day->only('is_school_day', 'label')
            : ['is_school_day' => CalendarDay::isSchoolDay($date), 'label' => null];

        $day->fill([...$data, 'source' => CalendarSource::Admin])->save();

        AuditLog::record('calendar.update', null, [
            'date' => $date,
            'old' => $old,
            'new' => $day->only('is_school_day', 'label'),
        ]);

        return $day;
    }
}
