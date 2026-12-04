<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index()
    {
        return Subject::orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:subjects'],
        ]);

        return response()->json(Subject::create($data), 201);
    }

    public function show(Subject $subject)
    {
        return $subject;
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('subjects')->ignore($subject)],
        ]);

        $subject->update($data);

        return $subject;
    }

    public function destroy(Subject $subject)
    {
        abort_if($subject->pbdRecords()->exists(), 422, 'This subject already has PBD records.');

        $subject->delete();

        return response()->noContent();
    }
}
