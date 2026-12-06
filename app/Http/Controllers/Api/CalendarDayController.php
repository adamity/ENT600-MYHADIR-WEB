<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CalendarDay;
use Illuminate\Http\Request;

class CalendarDayController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->validate(['month' => ['nullable', 'date_format:Y-m']])['month'] ?? now()->format('Y-m');

        return CalendarDay::month($month);
    }

    public function update(Request $request, string $date)
    {
        validator(['date' => $date], ['date' => ['date_format:Y-m-d']])->validate();

        $data = $request->validate([
            'is_school_day' => ['required', 'boolean'],
            'label' => ['nullable', 'string', 'max:100'],
        ]);

        return CalendarDay::setByAdmin($date, $request->boolean('is_school_day'), $data['label'] ?? null);
    }
}
