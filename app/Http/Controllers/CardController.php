<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Enrolment;
use App\Models\Student;

class CardController extends Controller
{
    public function student(Student $student)
    {
        return view('cards.print', [
            'cards' => [['student' => $student, 'class' => $student->currentEnrolment?->classroom?->name]],
            'back' => route('students.show', $student),
        ]);
    }

    public function classroom(Classroom $classroom)
    {
        return view('cards.print', [
            'cards' => $classroom->enrolments()
                ->whereNull('left_on')
                ->with('student')
                ->get()
                ->sortBy('student.name')
                ->map(fn(Enrolment $enrolment) => ['student' => $enrolment->student, 'class' => $classroom->name]),
            'back' => route('classrooms.show', $classroom),
        ]);
    }
}
