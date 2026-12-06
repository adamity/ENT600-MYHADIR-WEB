<?php

namespace App\Http\Controllers;

use App\Models\CalendarDay;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $month = $data['month'] ?? substr($data['date'] ?? today()->toDateString(), 0, 7);
        $days = CalendarDay::month($month);

        return view('calendar.index', [
            'month' => Carbon::parse("{$month}-01"),
            'days' => $days,
            'selected' => $days->firstWhere('date', $data['date'] ?? null),
            'state' => Setting::state(),
        ]);
    }

    public function update(Request $request, string $date)
    {
        validator(['date' => $date], ['date' => ['date_format:Y-m-d']])->validate();
        $data = $request->validate(['label' => ['nullable', 'string', 'max:100']]);

        CalendarDay::setByAdmin($date, $request->boolean('is_school_day'), $data['label'] ?? null);

        return redirect()
            ->route('calendar.index', ['month' => substr($date, 0, 7), 'date' => $date])
            ->with('status', Carbon::parse($date)->format('j M Y') . ' saved.');
    }
}
