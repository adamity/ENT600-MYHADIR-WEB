<?php

namespace App\Http\Controllers;

use App\Enums\State;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function edit()
    {
        return view('settings.edit', ['settings' => Setting::pluck('value', 'key')]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'school_name' => ['required', 'string', 'max:255'],
            'state' => ['required', Rule::enum(State::class)],
            'current_year' => ['required', 'integer', 'between:2000,2100'],
            'late_cutoff' => ['required', 'date_format:H:i'],
        ]);

        Setting::put($data);

        return back()->with('status', 'Settings saved.');
    }
}
