<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index()
    {
        return view('subjects.index', [
            'subjects' => Subject::withCount([
                'pbdRecords',
                'teachings as classes_count' => fn($query) => $query->whereRelation('classroom', 'academic_year', Setting::currentYear()),
            ])->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $subject = Subject::create($request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:subjects'],
        ]));

        return back()->with('status', "{$subject->name} added.");
    }

    public function update(Request $request, Subject $subject)
    {
        $subject->update($request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('subjects')->ignore($subject)],
        ]));

        return back()->with('status', 'Subject renamed.');
    }

    public function destroy(Subject $subject)
    {
        if ($subject->pbdRecords()->exists()) {
            return back()->with('error', 'This subject already has PBD records, so it stays.');
        }

        $subject->delete();

        return back()->with('status', "{$subject->name} deleted.");
    }
}
