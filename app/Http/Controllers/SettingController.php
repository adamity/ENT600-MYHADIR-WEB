<?php

namespace App\Http\Controllers;

use App\Enums\State;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function edit()
    {
        return view('settings.edit', ['settings' => Setting::pluck('value', 'key'), 'logo' => Setting::logoUrl()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'school_name' => ['required', 'string', 'max:255'],
            'state' => ['required', Rule::enum(State::class)],
            'current_year' => ['required', 'integer', 'between:2000,2100'],
            'late_cutoff' => ['required', 'date_format:H:i'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:1024'],
        ], ['logo.max' => 'The logo can be up to 1 MB.']);

        $values = Arr::except($data, 'logo');
        $oldLogo = Setting::valueOf('school_logo');

        if ($request->hasFile('logo')) {
            $values['school_logo'] = $request->file('logo')->store('logo');
        } elseif ($request->boolean('remove_logo')) {
            $values['school_logo'] = '';
        }

        Setting::put($values);

        if (isset($values['school_logo']) && $oldLogo) {
            Storage::delete($oldLogo);
        }

        return back()->with('status', 'Settings saved.');
    }

    // Served by a route, not from public/storage, so it works without storage:link and on any address the laptop has.
    public function logo()
    {
        $path = Setting::valueOf('school_logo');
        abort_unless($path && Storage::exists($path), 404);

        return response()->file(Storage::path($path), ['Cache-Control' => 'public, max-age=31536000, immutable']);
    }
}
