<?php

namespace App\Http\Controllers\Api;

use App\Enums\State;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function index()
    {
        return Setting::pluck('value', 'key');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'school_name' => ['sometimes', 'string', 'max:255'],
            'current_year' => ['sometimes', 'integer', 'between:2000,2100'],
            'late_cutoff' => ['sometimes', 'date_format:H:i'],
            'state' => ['sometimes', Rule::enum(State::class)],
        ]);

        Setting::put($data);

        return Setting::pluck('value', 'key');
    }
}
