<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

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
            'state' => ['sometimes', 'string', 'max:50'],
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        return Setting::pluck('value', 'key');
    }
}
